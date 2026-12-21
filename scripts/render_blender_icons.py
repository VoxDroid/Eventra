#!/usr/bin/env python3
"""
Render Eventra's 10-icon 2D outlined suite using headless Blender 3.4.1 (Cycles
orthographic flat emission geometry — zero 3D shading, zero specular).

Usage:
    blender --background --python scripts/render_blender_icons.py -- [out_dir]
"""
import math
import os
import sys
import bpy
import bmesh

argv = sys.argv
args = argv[argv.index("--") + 1 :] if "--" in argv else []
OUT_DIR = args[0] if args else "public/images/icons"
os.makedirs(OUT_DIR, exist_ok=True)

# Architectural Hairline-Canvas Flat 2D Palette (exact sRGB hex -> linear)
INK = "#1A1D21"
PAPER = "#FAF8F3"
STONE = "#E5E1D8"
STONE_DARK = "#C9C3B6"
ACCENT = "#C2410C"
ACCENT_SOFT = "#F7E3D8"
SUCCESS = "#147536"
SUCCESS_SOFT = "#DCF0E3"
WARN = "#A34A08"
WARN_SOFT = "#FBEAD6"
SLATE = "#3C434F"

RENDER_RES = 512  # 4x supersampled; downsampled to 128x128 with Lanczos
FINAL_RES = 128
STROKE = 0.085


def srgb_to_linear(c):
    if c <= 0.04045:
        return c / 12.92
    return ((c + 0.055) / 1.055) ** 2.4


def hex_to_rgba(h):
    h = h.lstrip("#")
    r = srgb_to_linear(int(h[0:2], 16) / 255.0)
    g = srgb_to_linear(int(h[2:4], 16) / 255.0)
    b = srgb_to_linear(int(h[4:6], 16) / 255.0)
    return (r, g, b, 1.0)


_MAT_CACHE = {}


def flat_mat(hex_color):
    if hex_color in _MAT_CACHE:
        return _MAT_CACHE[hex_color]
    mat = bpy.data.materials.new(name=f"flat_{hex_color}")
    mat.use_nodes = True
    nt = mat.node_tree
    nt.nodes.clear()
    out = nt.nodes.new("ShaderNodeOutputMaterial")
    em = nt.nodes.new("ShaderNodeEmission")
    em.inputs["Color"].default_value = hex_to_rgba(hex_color)
    em.inputs["Strength"].default_value = 1.0
    nt.links.new(em.outputs["Emission"], out.inputs["Surface"])
    _MAT_CACHE[hex_color] = mat
    return mat


def reset_scene():
    bpy.ops.wm.read_factory_settings(use_empty=True)
    _MAT_CACHE.clear()
    scene = bpy.context.scene
    scene.render.engine = "CYCLES"
    scene.cycles.device = "CPU"
    scene.cycles.samples = 16
    scene.cycles.use_denoising = False
    scene.cycles.filter_width = 1.2
    scene.render.resolution_x = RENDER_RES
    scene.render.resolution_y = RENDER_RES
    scene.render.resolution_percentage = 100
    scene.render.image_settings.file_format = "PNG"
    scene.render.image_settings.color_mode = "RGBA"
    scene.render.film_transparent = True
    scene.view_settings.view_transform = "Standard"
    scene.view_settings.look = "None"
    scene.view_settings.exposure = 0.0
    scene.view_settings.gamma = 1.0

    cam_data = bpy.data.cameras.new("OrthoCam")
    cam_data.type = "ORTHO"
    cam_data.ortho_scale = 2.35
    cam_obj = bpy.data.objects.new("OrthoCam", cam_data)
    scene.collection.objects.link(cam_obj)
    cam_obj.location = (0.0, 0.0, 10.0)
    cam_obj.rotation_euler = (0.0, 0.0, 0.0)
    scene.camera = cam_obj
    return scene


def make_poly(name, pts, z, hex_color):
    mesh = bpy.data.meshes.new(name)
    bm = bmesh.new()
    verts = [bm.verts.new((x, y, z)) for (x, y) in pts]
    bm.faces.new(verts)
    bm.to_mesh(mesh)
    bm.free()
    obj = bpy.data.objects.new(name, mesh)
    bpy.context.scene.collection.objects.link(obj)
    obj.data.materials.append(flat_mat(hex_color))
    return obj


def rounded_rect_pts(cx, cy, w, h, r, segs=10):
    r = max(0.0, min(r, w / 2.0, h / 2.0))
    pts = []
    corners = [
        (cx + w / 2 - r, cy + h / 2 - r, 0.0, math.pi / 2),
        (cx - w / 2 + r, cy + h / 2 - r, math.pi / 2, math.pi),
        (cx - w / 2 + r, cy - h / 2 + r, math.pi, 3 * math.pi / 2),
        (cx + w / 2 - r, cy - h / 2 + r, 3 * math.pi / 2, 2 * math.pi),
    ]
    for ox, oy, a0, a1 in corners:
        for i in range(segs + 1):
            a = a0 + (a1 - a0) * (i / segs)
            pts.append((ox + r * math.cos(a), oy + r * math.sin(a)))
    return pts


def circle_pts(cx, cy, r, segs=48):
    return [
        (cx + r * math.cos(2 * math.pi * i / segs), cy + r * math.sin(2 * math.pi * i / segs))
        for i in range(segs)
    ]


def arc_pts(cx, cy, r, a0_deg, a1_deg, segs=24):
    a0, a1 = math.radians(a0_deg), math.radians(a1_deg)
    return [
        (cx + r * math.cos(a0 + (a1 - a0) * i / segs), cy + r * math.sin(a0 + (a1 - a0) * i / segs))
        for i in range(segs + 1)
    ]


class ZStack:
    def __init__(self):
        self.z = 0.0

    def next(self):
        self.z += 0.01
        return self.z


def add_rounded_rect(z, cx, cy, w, h, r, fill, outline=INK, stroke=STROKE, segs=10):
    if outline and stroke > 0:
        make_poly("rr_o", rounded_rect_pts(cx, cy, w + stroke * 2, h + stroke * 2, r + stroke, segs), z.next(), outline)
    if fill:
        make_poly("rr_f", rounded_rect_pts(cx, cy, w, h, r, segs), z.next(), fill)


def add_circle(z, cx, cy, r, fill, outline=INK, stroke=STROKE, segs=48):
    if outline and stroke > 0:
        make_poly("c_o", circle_pts(cx, cy, r + stroke, segs), z.next(), outline)
    if fill:
        make_poly("c_f", circle_pts(cx, cy, r, segs), z.next(), fill)


def add_capsule(z, x1, y1, x2, y2, thickness, color, segs=12):
    dx, dy = x2 - x1, y2 - y1
    length = math.hypot(dx, dy)
    if length < 1e-6:
        add_circle(z, x1, y1, thickness / 2.0, color, outline=None, stroke=0, segs=24)
        return
    r = thickness / 2.0
    ang = math.atan2(dy, dx)
    pts = []
    for i in range(segs + 1):
        a = ang - math.pi / 2 + math.pi * (i / segs)
        pts.append((x2 + r * math.cos(a), y2 + r * math.sin(a)))
    for i in range(segs + 1):
        a = ang + math.pi / 2 + math.pi * (i / segs)
        pts.append((x1 + r * math.cos(a), y1 + r * math.sin(a)))
    make_poly("cap", pts, z.next(), color)


def build_calendar(z):
    add_rounded_rect(z, 0.0, -0.08, 1.56, 1.38, 0.16, PAPER)
    hdr_top = rounded_rect_pts(0.0, 0.38, 1.56, 0.46, 0.16, 10)
    hdr_pts = [p for p in hdr_top if p[1] >= 0.38] + [(-0.78, 0.17), (0.78, 0.17)]
    make_poly("cal_hdr", hdr_pts, z.next(), ACCENT)
    add_capsule(z, -0.78, 0.17, 0.78, 0.17, STROKE, INK)
    for bx in (-0.42, 0.42):
        add_rounded_rect(z, bx, 0.64, 0.16, 0.30, 0.08, PAPER, stroke=STROKE * 0.92)
    for r_idx, yy in enumerate((-0.12, -0.46)):
        for c_idx, xx in enumerate((-0.42, 0.0, 0.42)):
            col = ACCENT if (r_idx == 0 and c_idx == 1) else STONE
            add_rounded_rect(z, xx, yy, 0.24, 0.20, 0.05, col, outline=INK, stroke=0.045, segs=6)


def build_events(z):
    add_rounded_rect(z, 0.0, 0.0, 1.66, 1.12, 0.14, PAPER)
    add_rounded_rect(z, -0.34, 0.0, 0.78, 0.88, 0.06, ACCENT_SOFT, outline=None, stroke=0)
    make_poly("stub_bg", rounded_rect_pts(0.49, 0.0, 0.68, 1.12, 0.14, 10), z.next(), ACCENT)
    make_poly("stub_sq", [(0.15, -0.56), (0.45, -0.56), (0.45, 0.56), (0.15, 0.56)], z.next(), ACCENT)
    for dy in (-0.36, -0.18, 0.0, 0.18, 0.36):
        add_capsule(z, 0.15, dy - 0.04, 0.15, dy + 0.04, STROKE * 0.85, INK)
    add_capsule(z, -0.60, 0.22, -0.06, 0.22, 0.11, INK)
    add_capsule(z, -0.60, -0.02, -0.18, -0.02, 0.08, SLATE)
    add_capsule(z, -0.60, -0.24, -0.28, -0.24, 0.08, STONE_DARK)
    add_circle(z, 0.49, 0.20, 0.10, PAPER, outline=INK, stroke=0.04)
    add_capsule(z, 0.34, -0.12, 0.64, -0.12, 0.075, PAPER)
    add_capsule(z, 0.39, -0.30, 0.59, -0.30, 0.075, PAPER)


def build_venues(z):
    add_rounded_rect(z, 0.0, -0.62, 1.66, 0.20, 0.04, STONE)
    add_rounded_rect(z, 0.0, -0.12, 1.38, 0.80, 0.04, PAPER)
    for px in (-0.42, 0.0, 0.42):
        add_rounded_rect(z, px, -0.12, 0.18, 0.66, 0.03, STONE, outline=INK, stroke=0.055)
    add_rounded_rect(z, 0.0, -0.24, 0.30, 0.42, 0.04, ACCENT_SOFT, outline=INK, stroke=0.055)
    add_rounded_rect(z, 0.0, 0.26, 1.56, 0.16, 0.03, PAPER)
    make_poly("ped_o", [(-0.92, 0.33), (0.92, 0.33), (0.0, 0.88)], z.next(), INK)
    make_poly("ped_f", [(-0.74, 0.40), (0.74, 0.40), (0.0, 0.78)], z.next(), ACCENT)
    add_circle(z, 0.0, 0.54, 0.075, PAPER, outline=INK, stroke=0.04)


def build_organizations(z):
    add_capsule(z, 0.0, 0.36, 0.0, 0.0, STROKE * 1.15, INK)
    add_capsule(z, -0.52, 0.0, 0.52, 0.0, STROKE * 1.15, INK)
    add_capsule(z, -0.52, 0.0, -0.52, -0.34, STROKE * 1.15, INK)
    add_capsule(z, 0.0, 0.0, 0.0, -0.34, STROKE * 1.15, INK)
    add_capsule(z, 0.52, 0.0, 0.52, -0.34, STROKE * 1.15, INK)
    add_rounded_rect(z, 0.0, 0.46, 0.84, 0.46, 0.10, ACCENT)
    add_capsule(z, -0.22, 0.46, 0.22, 0.46, 0.08, PAPER)
    for idx, nx in enumerate((-0.52, 0.0, 0.52)):
        fill = ACCENT_SOFT if idx == 1 else PAPER
        add_rounded_rect(z, nx, -0.46, 0.40, 0.40, 0.09, fill)
        add_circle(z, nx, -0.46, 0.075, SLATE if idx != 1 else ACCENT, outline=None, stroke=0)


def build_submit(z):
    add_rounded_rect(z, -0.14, 0.0, 1.18, 1.46, 0.12, PAPER)
    add_capsule(z, -0.48, 0.40, 0.12, 0.40, 0.09, INK)
    add_capsule(z, -0.48, 0.14, 0.20, 0.14, 0.075, STONE_DARK)
    add_capsule(z, -0.48, -0.10, 0.04, -0.10, 0.075, STONE_DARK)
    add_capsule(z, -0.48, -0.34, -0.06, -0.34, 0.075, STONE_DARK)
    add_rounded_rect(z, 0.30, 0.58, 0.30, 0.30, 0.05, STONE, outline=INK, stroke=0.055)
    add_circle(z, 0.46, -0.40, 0.38, ACCENT, outline=INK, stroke=STROKE * 0.95)
    add_capsule(z, 0.46, -0.58, 0.46, -0.22, 0.09, PAPER)
    add_capsule(z, 0.31, -0.36, 0.46, -0.21, 0.09, PAPER)
    add_capsule(z, 0.61, -0.36, 0.46, -0.21, 0.09, PAPER)


def build_bell(z):
    add_circle(z, 0.0, 0.66, 0.15, STONE, outline=INK, stroke=0.07)
    add_circle(z, 0.0, -0.58, 0.19, WARN, outline=INK, stroke=0.075)

    def dome_pts(pad=0.0):
        pts = list(arc_pts(0.0, 0.14, 0.48 + pad, 0, 180, 28))
        pts.append((-0.52 - pad, -0.16))
        pts.append((-0.68 - pad, -0.44 - pad * 0.4))
        pts.append((0.68 + pad, -0.44 - pad * 0.4))
        pts.append((0.52 + pad, -0.16))
        return pts

    make_poly("bell_o", dome_pts(STROKE), z.next(), INK)
    make_poly("bell_f", dome_pts(0.0), z.next(), WARN_SOFT)
    add_rounded_rect(z, 0.0, -0.39, 1.24, 0.16, 0.06, WARN, outline=INK, stroke=0.05)
    add_circle(z, 0.48, 0.48, 0.20, ACCENT, outline=INK, stroke=0.07)


def build_attendees(z):
    # Secondary person (back right, stone fill)
    add_rounded_rect(z, 0.36, -0.34, 0.72, 0.56, 0.28, STONE, outline=INK, stroke=0.075, segs=12)
    add_circle(z, 0.36, 0.28, 0.24, STONE, outline=INK, stroke=0.075)
    # Primary person (front left, clean vermilion torso without minus bar!)
    add_rounded_rect(z, -0.22, -0.40, 0.90, 0.66, 0.33, ACCENT, outline=INK, stroke=STROKE, segs=14)
    add_circle(z, -0.22, 0.34, 0.29, PAPER, outline=INK, stroke=STROKE)


def build_approval(z):
    add_circle(z, 0.0, 0.0, 0.78, SUCCESS_SOFT, outline=INK, stroke=STROKE)
    add_circle(z, 0.0, 0.0, 0.58, SUCCESS, outline=INK, stroke=0.06)
    chk = [(-0.27, -0.01), (-0.06, -0.22), (0.30, 0.20)]
    add_capsule(z, chk[0][0], chk[0][1], chk[1][0], chk[1][1], 0.16, PAPER)
    add_capsule(z, chk[1][0], chk[1][1], chk[2][0], chk[2][1], 0.16, PAPER)


def build_pending(z):
    add_rounded_rect(z, 0.0, 0.84, 0.34, 0.16, 0.06, WARN, outline=INK, stroke=0.06)
    add_rounded_rect(z, 0.52, 0.56, 0.18, 0.14, 0.04, WARN, outline=INK, stroke=0.05)
    add_circle(z, 0.0, -0.04, 0.74, WARN_SOFT, outline=INK, stroke=STROKE)
    add_circle(z, 0.0, -0.04, 0.58, PAPER, outline=INK, stroke=0.055)
    for ang_deg in (0, 90, 180, 270):
        a = math.radians(ang_deg)
        add_capsule(z, 0.41 * math.cos(a), -0.04 + 0.41 * math.sin(a), 0.51 * math.cos(a), -0.04 + 0.51 * math.sin(a), 0.055, INK)
    add_capsule(z, 0.0, -0.04, 0.0, 0.32, 0.085, WARN)
    add_capsule(z, 0.0, -0.04, 0.28, -0.18, 0.085, INK)
    add_circle(z, 0.0, -0.04, 0.095, ACCENT, outline=INK, stroke=0.045)


def build_export(z):
    # Seamless single U-shaped tray (outline polygon + inset stone fill — zero seam artifacts!)
    def u_tray_pts(ox, oy, w_out, h_out, wall, base, pad=0.0):
        hw = w_out / 2.0 + pad
        y_bot = oy - base / 2.0 - pad
        y_in = oy + base / 2.0 + pad
        y_top = oy + h_out + pad
        in_x = w_out / 2.0 - wall - pad
        return [
            (-hw, y_bot),
            (hw, y_bot),
            (hw, y_top),
            (in_x, y_top),
            (in_x, y_in),
            (-in_x, y_in),
            (-in_x, y_top),
            (-hw, y_top),
        ]

    # Single clean outline stroke with rounded capsules around U-shape
    p = u_tray_pts(0.0, -0.46, 1.48, 0.54, 0.22, 0.22, pad=0.0)
    # Build ink outline by thick capsules on all 8 outer segments + solid inner fill
    for i in range(len(p)):
        x1, y1 = p[i]
        x2, y2 = p[(i + 1) % len(p)]
        add_capsule(z, x1, y1, x2, y2, STROKE * 1.95, INK)
    # Fill inner U-shape seamlessly via 3 overlapping STONE rects (above ink outline)
    make_poly("u_base", [(-0.74, -0.57), (0.74, -0.57), (0.74, -0.35), (-0.74, -0.35)], z.next(), STONE)
    make_poly("u_left", [(-0.74, -0.57), (-0.52, -0.57), (-0.52, 0.08), (-0.74, 0.08)], z.next(), STONE)
    make_poly("u_right", [(0.52, -0.57), (0.74, -0.57), (0.74, 0.08), (0.52, 0.08)], z.next(), STONE)

    # Bold vermilion upward arrow rising out of tray
    stem_o = 0.36
    stem_f = 0.20
    add_capsule(z, 0.0, -0.14, 0.0, 0.56, stem_o, INK)
    add_capsule(z, -0.36, 0.24, 0.0, 0.62, stem_o, INK)
    add_capsule(z, 0.36, 0.24, 0.0, 0.62, stem_o, INK)
    add_capsule(z, 0.0, -0.14, 0.0, 0.56, stem_f, ACCENT)
    add_capsule(z, -0.36, 0.24, 0.0, 0.62, stem_f, ACCENT)
    add_capsule(z, 0.36, 0.24, 0.0, 0.62, stem_f, ACCENT)


ICONS = {
    "calendar": build_calendar,
    "events": build_events,
    "venues": build_venues,
    "organizations": build_organizations,
    "submit": build_submit,
    "bell": build_bell,
    "attendees": build_attendees,
    "approval": build_approval,
    "pending": build_pending,
    "export": build_export,
}


def downsample_128(path):
    try:
        from PIL import Image
    except ImportError as exc:
        raise RuntimeError('Pillow is required to downsample icons to 128x128') from exc
    im = Image.open(path).convert("RGBA")
    bbox = im.getbbox()
    if bbox:
        l, t, r, b = bbox
        cx, cy = (l + r) / 2.0, (t + b) / 2.0
        half = max(r - l, b - t) / 2.0 * 1.12
        sq = Image.new("RGBA", (int(half * 2), int(half * 2)), (0, 0, 0, 0))
        sq.paste(im, (int(half - cx), int(half - cy)))
        im_out = sq.resize((FINAL_RES, FINAL_RES), Image.Resampling.LANCZOS)
    else:
        im_out = im.resize((FINAL_RES, FINAL_RES), Image.Resampling.LANCZOS)
    im_out.save(path, optimize=True)


for name, builder in ICONS.items():
    scene = reset_scene()
    z = ZStack()
    builder(z)
    out_path = os.path.abspath(os.path.join(OUT_DIR, f"{name}.png"))
    scene.render.filepath = out_path
    bpy.ops.render.render(write_still=True)
    downsample_128(out_path)
    print(f"[RENDERED 2D OUTLINED 128x128] {name}.png -> {out_path}")

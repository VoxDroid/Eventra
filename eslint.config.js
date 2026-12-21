import js from '@eslint/js';
import configPrettier from 'eslint-config-prettier';
import globals from 'globals';

export default [
    {
        ignores: ['docs/**', 'vendor/**', 'node_modules/**', 'public/**', 'storage/**', 'bootstrap/cache/**', 'resources/js/calendar.js', 'resources/js/splash.js', 'coverage-report/**'],
    },
    js.configs.recommended,
    configPrettier,
    {
        files: ['**/*.js', '**/*.vue'],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: {
                ...globals.browser,
                ...globals.node,
            },
        },
        rules: {
            'indent': ['error', 4],
            'quotes': ['error', 'single'],
            'semi': ['error', 'always'],
        },
    },
];

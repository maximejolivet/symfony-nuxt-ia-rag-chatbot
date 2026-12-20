import { defineVitestConfig } from '@nuxt/test-utils/config';

export default defineVitestConfig({
  test: {
    environment: 'nuxt',
    globals: true,
    include: ['**/*.test.ts'],
    // Node 26 ships a built-in localStorage that is undefined without
    // --localstorage-file and shadows the test environment's one.
    execArgv: ['--no-experimental-webstorage'],
  },
});

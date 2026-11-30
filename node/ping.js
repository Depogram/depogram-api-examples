import { depogramPost, printJson } from './config.js';

printJson(await depogramPost('/api/v1/ping'));

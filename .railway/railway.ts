import {
    database,
    defineRailway,
    github,
    project,
    preserve,
    service,
    volume,
} from 'railway/iac';

export default defineRailway(() => {
    const mysql = database('MySQL', 'mysql', {
        image: 'mysql:8.4',
        output: 'MYSQL_URL',
        defaultMountPath: '/var/lib/mysql',
    });
    const photoStorage = volume('shift-log-volume', {
        region: 'iad',
        sizeMB: 500,
    });

    const app = service('Shift Log', {
        source: github('piterpng/shift-log', { branch: 'railway' }),
        env: {
            RAILWAY_DOCKERFILE_PATH: 'Dockerfile.railway',
            APP_NAME: 'Shift Log',
            APP_ENV: 'production',
            APP_DEBUG: 'false',
            APP_TIMEZONE: 'Asia/Jakarta',
            APP_KEY: preserve(),
            APP_URL: preserve(),
            LOG_CHANNEL: 'stderr',
            DB_CONNECTION: 'mysql',
            DB_URL: mysql.env.MYSQL_URL,
            SESSION_SECURE_COOKIE: 'true',
            LOCAL_STORAGE_PATH: '/data/private',
            INITIAL_ADMIN_NAME: 'Administrator',
            INITIAL_ADMIN_EMAIL: preserve(),
            INITIAL_ADMIN_PASSWORD: preserve(),
        },
        volumeMounts: {
            '/data': photoStorage,
        },
        preDeploy: 'sh -c "php artisan migrate --force && php artisan db:seed --force"',
        healthcheck: '/up',
        healthcheckTimeout: 300,
    });

    return project('Shift Log', { resources: [mysql, photoStorage, app] });
});

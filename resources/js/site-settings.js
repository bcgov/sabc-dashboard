import axios from 'axios';

export const DEFAULT_SITE_SETTINGS = {
    ministry_name: 'Ministry of Post-Secondary Education and Future Skills',
};

let cachedPromise = null;

export function fetchSiteSettings() {
    if (!cachedPromise) {
        cachedPromise = axios({
            url: '/dashboard/fetch-site-settings',
            method: 'get',
            headers: { Accept: 'application/json' },
        })
            .then(function (response) {
                return Object.assign({}, DEFAULT_SITE_SETTINGS, response.data.settings || {});
            })
            .catch(function (error) {
                cachedPromise = null;
                console.log(error);
                return Object.assign({}, DEFAULT_SITE_SETTINGS);
            });
    }

    return cachedPromise;
}


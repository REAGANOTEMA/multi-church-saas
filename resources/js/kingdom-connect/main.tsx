import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { APP_BASE_PATH } from './api';
import { App } from './App';

const container = document.getElementById('root');
if (!container) throw new Error('KINGDOM CONNECT root element is missing.');

createRoot(container).render(
    <StrictMode>
        <App />
    </StrictMode>,
);

if ('serviceWorker' in navigator && import.meta.env.PROD) {
    window.addEventListener('load', () => {
        void navigator.serviceWorker
            .register(`${APP_BASE_PATH}/sw.js`, { scope: `${APP_BASE_PATH}/` })
            .catch(() => undefined);
    });
}

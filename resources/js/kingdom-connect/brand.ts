type KingdomConfig = {
    name?: string;
    tagline?: string;
    developer?: string;
    developerUrl?: string;
    developerPhone?: string;
    scriptureReference?: string;
    scriptureText?: string;
    bibleTranslation?: string;
};

declare global {
    interface Window {
        KINGDOM_CONFIG?: KingdomConfig;
    }
}

const configured = typeof window === 'undefined' ? {} : window.KINGDOM_CONFIG ?? {};

export const brand = {
    name: configured.name ?? 'KINGDOM CONNECT',
    tagline: configured.tagline ?? 'One Body. One Faith. One Mission. Connected in Christ.',
    developer: configured.developer ?? 'Reagansoft Innovation Limited',
    developerUrl: configured.developerUrl ?? 'https://reagansoftinnovation.com',
    developerPhone: configured.developerPhone ?? '+256772514889',
    scriptureReference: configured.scriptureReference ?? 'Colossians 3:17',
    scriptureText:
        configured.scriptureText ??
        'Whatever you do, in word or deed, do everything in the name of the Lord Jesus.',
    bibleTranslation: configured.bibleTranslation ?? 'KJV (public domain)',
} as const;

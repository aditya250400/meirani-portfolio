import {
    // Social media
    FaTiktok,
    FaInstagram,
    FaFacebook,
    FaXTwitter,
    FaThreads,
    FaSnapchat,
    FaPinterest,
    FaReddit,
    FaTumblr,
    FaBluesky,
    FaMastodon,

    // Video & streaming
    FaYoutube,
    FaTwitch,
    FaBolt,
    FaVideo,

    // Music
    FaSpotify,
    FaSoundcloud,
    FaApple,
    FaBandcamp,

    // Professional & creative
    FaLinkedin,
    FaGithub,
    FaGitlab,
    FaMedium,
    FaBehance,
    FaDribbble,
    FaFigma,
    FaCodepen,
    FaStackOverflow,

    // Messaging
    FaWhatsapp,
    FaTelegram,
    FaDiscord,
    FaFacebookMessenger,
    FaLine,
    FaWeixin,
    FaViber,
    FaSkype,

    // Website & services
    FaTree,
    FaNewspaper,
    FaGoogle,
    FaGoogleDrive,
    FaDropbox,
    FaMicrosoft,

    // Marketplace
    FaBagShopping,
    FaStore,
    FaAmazon,
    FaEtsy,
    FaShopify,

    // Payment & support
    FaMugHot,
    FaPaypal,
    FaStripe,

    // Contact & general
    FaEnvelope,
    FaPhone,
    FaCommentDots,
    FaAddressBook,
    FaGlobe,
    FaMapLocationDot,
    FaCalendarDays,
    FaLink,
    FaScissors,
} from "react-icons/fa6";

const ICONS = {
    // Social media
    tiktok: FaTiktok,
    instagram: FaInstagram,
    facebook: FaFacebook,
    x: FaXTwitter,
    threads: FaThreads,
    snapchat: FaSnapchat,
    pinterest: FaPinterest,
    reddit: FaReddit,
    tumblr: FaTumblr,
    bluesky: FaBluesky,
    mastodon: FaMastodon,

    // Video & streaming
    youtube: FaYoutube,
    twitch: FaTwitch,
    kick: FaBolt,
    vimeo: FaVideo,

    // Music
    spotify: FaSpotify,
    soundcloud: FaSoundcloud,
    apple_music: FaApple,
    bandcamp: FaBandcamp,

    // Professional & creative
    linkedin: FaLinkedin,
    github: FaGithub,
    gitlab: FaGitlab,
    medium: FaMedium,
    behance: FaBehance,
    dribbble: FaDribbble,
    figma: FaFigma,
    codepen: FaCodepen,
    stackoverflow: FaStackOverflow,

    // Messaging
    whatsapp: FaWhatsapp,
    telegram: FaTelegram,
    discord: FaDiscord,
    messenger: FaFacebookMessenger,
    line: FaLine,
    wechat: FaWeixin,
    signal: FaLink,
    viber: FaViber,
    skype: FaSkype,

    // Website & services
    linktree: FaTree,
    beacons: FaLink,
    substack: FaNewspaper,
    blog: FaNewspaper,
    google: FaGoogle,
    google_drive: FaGoogleDrive,
    dropbox: FaDropbox,
    microsoft: FaMicrosoft,
    apple: FaApple,

    // Marketplace
    shopee: FaBagShopping,
    tokopedia: FaStore,
    lazada: FaBagShopping,
    amazon: FaAmazon,
    etsy: FaEtsy,
    shopify: FaShopify,
    collshp: FaBagShopping,

    // Payment & support
    saweria: FaMugHot,
    paypal: FaPaypal,
    stripe: FaStripe,
    patreon: FaMugHot,
    kofi: FaMugHot,
    buymeacoffee: FaMugHot,

    // Contact
    email: FaEnvelope,
    phone: FaPhone,
    sms: FaCommentDots,
    contact: FaAddressBook,

    // Other
    capcut: FaScissors,
    maps: FaMapLocationDot,
    calendar: FaCalendarDays,
};

export default function SocialIcon({ name, className = "w-5 h-5" }) {
    const Icon = ICONS[name] ?? FaLink;

    return <Icon className={className} aria-hidden="true" />;
}

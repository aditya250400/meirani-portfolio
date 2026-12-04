import SocialIcon from "./SocialIcon";

export default function LinkButton({ label, url, icon }) {
    const external = /^https?:/.test(url);
    return (
        <a
            href={url}
            target={external ? "_blank" : undefined}
            rel="noopener"
            className="lb"
        >
            <span className="flex items-center gap-3">
                <SocialIcon name={icon} />
                {label}
            </span>
            <span aria-hidden="true">↗</span>
        </a>
    );
}

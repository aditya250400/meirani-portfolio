import { usePage } from "@inertiajs/react";
import SocialIcon from "./SocialIcon";

export default function CtaSection() {
    const { site } = usePage().props;
    return (
        <section className="p-8 mt-24 border border-orchid md:p-12 bg-white/30">
            <h2 className="max-w-xl text-3xl font-extrabold font-display md:text-4xl text-rose">
                Punya ide filter, lens, atau template? Ceritakan ke saya.
            </h2>
            {site.whatsapp && (
                <a
                    href={site.whatsapp}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-3 px-6 py-3 mt-6 font-extrabold text-white bg-orchid font-display"
                >
                    <SocialIcon name="whatsapp" />
                    Chat lewat WhatsApp
                </a>
            )}
        </section>
    );
}

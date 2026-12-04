import { usePage } from "@inertiajs/react";
import LinkButton from "../Components/LinkButton";
import SectionTitle from "../Components/SectionTitle";
import Seo from "../Components/Seo";
import SocialIcon from "@/Components/SocialIcon";

export default function Contact({ groups }) {
    const { site } = usePage().props;

    return (
        <section className="max-w-3xl pt-12">
            <Seo
                title="Contact"
                description="Hubungi Meirani lewat WhatsApp atau sosial media."
            />
            <SectionTitle>Contact</SectionTitle>

            <p className="text-lg max-w-prose">
                {site.open && (
                    <span className="inline-block px-3 py-1 mr-2 font-bold border border-orchid font-display text-orchid">
                        {site.availability}
                    </span>
                )}
                Cara tercepat menghubungi saya adalah lewat WhatsApp atau DM
                sosial media.
            </p>

            {site.whatsapp && (
                <a
                    href={site.whatsapp}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-3 px-8 py-4 mt-6 text-lg font-extrabold text-white bg-orchid font-display"
                >
                    <SocialIcon name="whatsapp" />
                    Chat lewat WhatsApp
                </a>
            )}

            {groups.map((g) => (
                <div key={g.label}>
                    <h3 className="mt-10 mb-3 text-xl font-bold font-display text-rose">
                        {g.label}
                    </h3>
                    <div className="grid gap-3">
                        {g.links.map((l) => (
                            <LinkButton
                                icon={l.icon}
                                key={l.label}
                                label={l.label}
                                url={l.url}
                            />
                        ))}
                    </div>
                </div>
            ))}
        </section>
    );
}

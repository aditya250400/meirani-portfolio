import { useEffect, useRef, useState } from "react";
import { Link, usePage } from "@inertiajs/react";
import { MusicContext } from "../Components/MusicContext";
import SocialIcon from "@/Components/SocialIcon";

const NAV = [
    ["/", "Home", (p) => p === "/"],
    ["/projects", "Projects", (p) => p.startsWith("/projects")],
    ["/blog", "Blog", (p) => p.startsWith("/blog")],
    ["/contact", "Contact", (p) => p.startsWith("/contact")],
];

export default function SiteLayout({ children }) {
    const page = usePage();
    const { site, footerLinks } = page.props;
    const path = page.url.split("?")[0];

    const [menu, setMenu] = useState(false);
    const [playing, setPlaying] = useState(false);
    const audio = useRef(null);
    const track = site.track;

    // Kecepatan animasi mengikuti BPM lagu aktif
    useEffect(() => {
        document.documentElement.style.setProperty("--bpm", track?.bpm ?? 96);
    }, [track?.bpm]);

    // Tutup menu mobile setelah pindah halaman
    useEffect(() => {
        setMenu(false);
    }, [path]);

    const toggle = () => {
        const next = !playing;
        setPlaying(next);
        const el = audio.current;
        if (!el || !track?.url) return; // tanpa file lagu: hanya animasi
        if (next) el.play().catch(() => setPlaying(false));
        else el.pause();
    };

    const links = NAV.map(([href, label, isActive]) => (
        <Link
            key={href}
            href={href}
            className={`py-2 ${isActive(path) ? "border-b-2 border-orchid" : ""}`}
        >
            {label}
        </Link>
    ));

    return (
        <MusicContext.Provider value={{ playing, toggle }}>
            <div className={`min-h-screen ${playing ? "playing" : ""}`}>
                <div className="bokeh w-72 h-72 bg-petal -top-10 -left-10" />
                <div className="bottom-0 right-0 bokeh w-96 h-96 bg-lilac" />

                <header className="sticky top-0 z-30 border-b border-orchid/20 bg-blush/80 backdrop-blur-md">
                    <div className="flex items-center justify-between h-16 max-w-6xl px-5 mx-auto">
                        <Link
                            href="/"
                            className="flex items-center gap-2.5 font-extrabold font-display text-rose transition-opacity hover:opacity-80"
                        >
                            <div className="flex items-center justify-center overflow-hidden rounded-full shadow-sm w-9 h-9 bg-white/70 ring-1 ring-orchid/20">
                                <img
                                    src={site.favicon}
                                    alt="Meirani"
                                    className="object-cover w-full h-full rounded-full"
                                />
                            </div>
                            <span className="text-lg tracking-tight">
                                Meirani
                            </span>
                        </Link>

                        <nav className="items-center hidden font-bold md:flex gap-7 font-display text-rose">
                            {links}
                        </nav>

                        <button
                            type="button"
                            onClick={() => setMenu((m) => !m)}
                            aria-label="Menu"
                            aria-expanded={menu}
                            className="px-4 py-2 text-sm font-bold transition-all rounded-full md:hidden font-display text-rose bg-orchid/10 hover:bg-orchid/20"
                        >
                            {menu ? "Close" : "Menu"}
                        </button>
                    </div>

                    {menu && (
                        <nav className="flex flex-col gap-2 px-5 pt-2 pb-5 font-bold border-t font-display text-rose md:hidden border-orchid/10">
                            {links}
                        </nav>
                    )}
                </header>

                <main className="max-w-6xl px-5 mx-auto">{children}</main>

                <footer className="flex flex-wrap justify-between max-w-6xl gap-3 px-5 pt-8 mx-auto mt-24 text-sm border-t pb-28 border-orchid/30">
                    <p>
                        © {new Date().getFullYear()} {site.name}. Dibuat dengan
                        bunga dan piksel.
                    </p>
                    <p className="flex flex-wrap gap-4 font-bold font-display text-orchid">
                        {footerLinks.map((l) => (
                            <a
                                key={l.label}
                                href={l.url}
                                aria-label={l.label}
                                title={l.label}
                                target={
                                    /^https?:/.test(l.url)
                                        ? "_blank"
                                        : undefined
                                }
                                rel="noopener"
                            >
                                <SocialIcon name={l.icon} className="w-5 h-5" />
                            </a>
                        ))}
                    </p>
                </footer>

                {/* Music player: tetap ada di semua halaman */}
                {track && (
                    <div className="fixed z-40 left-3 bottom-3 sm:left-4 sm:bottom-4">
                        <button
                            type="button"
                            onClick={toggle}
                            aria-pressed={playing}
                            aria-label={
                                playing ? "Pause music" : "Listen to music"
                            }
                            className="flex items-center gap-2 sm:gap-3 bg-white/90 backdrop-blur border border-orchid px-3 sm:px-4 py-3 sm:py-2.5 font-display font-extrabold text-orchid shadow-lg text-xs sm:text-sm"
                        >
                            <span>{playing ? "❚❚" : "▶"}</span>
                            <span>
                                {playing ? "Now playing" : "Listen & Explore"}
                            </span>
                            <span className="eq" aria-hidden="true">
                                <i />
                                <i />
                                <i />
                                <i />
                            </span>
                        </button>
                        <audio
                            ref={audio}
                            src={track?.url ?? undefined}
                            loop
                            preload="none"
                        />
                    </div>
                )}

                {site.whatsapp && (
                    <a
                        href={site.whatsapp}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="fixed z-40 flex items-center gap-2 sm:gap-3 px-3 sm:px-5 py-3 font-extrabold text-white shadow-lg right-3 bottom-3 sm:right-4 sm:bottom-4 bg-orchid font-display text-xs sm:text-sm"
                    >
                        <SocialIcon
                            name="whatsapp"
                            className="w-5 h-5 shrink-0"
                        />
                        <span className="hidden sm:inline">Chat WhatsApp</span>
                        <span className="sm:hidden">WhatsApp</span>
                    </a>
                )}
            </div>
        </MusicContext.Provider>
    );
}

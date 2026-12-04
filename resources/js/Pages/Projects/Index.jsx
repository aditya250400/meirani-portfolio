import { Link } from '@inertiajs/react';
import Pager from '../../Components/Pager';
import ProjectCard from '../../Components/ProjectCard';
import SectionTitle from '../../Components/SectionTitle';
import Seo from '../../Components/Seo';

export default function Index({ projects, platforms, active }) {
    return (
        <section className="pt-12">
            <Seo title="Karya" description="Filter, lens, dan template AR karya Meirani." />
            <SectionTitle>Karya</SectionTitle>

            <div className="flex flex-wrap gap-2 mb-8">
                <Link href="/projects" className={`chip ${!active ? 'on' : ''}`}>Semua</Link>
                {platforms.map((p) => (
                    <Link key={p.slug} href={`/projects?platform=${p.slug}`} className={`chip ${active === p.slug ? 'on' : ''}`}>
                        {p.name}
                    </Link>
                ))}
            </div>

            {projects.data.length === 0 ? (
                <p className="opacity-70">Belum ada karya di kategori ini.</p>
            ) : (
                <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    {projects.data.map((p) => <ProjectCard key={p.url} project={p} />)}
                </div>
            )}

            <Pager links={projects.links} meta={projects.meta} />
        </section>
    );
}

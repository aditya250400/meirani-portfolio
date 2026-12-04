import Pager from '../../Components/Pager';
import PostCard from '../../Components/PostCard';
import SectionTitle from '../../Components/SectionTitle';
import Seo from '../../Components/Seo';

export default function Index({ posts }) {
    return (
        <section className="pt-12 max-w-3xl">
            <Seo title="Blog" description="Tulisan tentang AR, filter, dan konten kreatif." />
            <SectionTitle>Blog</SectionTitle>

            {posts.data.length === 0 ? (
                <p className="opacity-70">Belum ada tulisan.</p>
            ) : (
                <div className="grid gap-6">
                    {posts.data.map((b) => <PostCard key={b.url} post={b} />)}
                </div>
            )}

            <Pager links={posts.links} meta={posts.meta} />
        </section>
    );
}

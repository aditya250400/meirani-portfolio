import { Head, usePage } from '@inertiajs/react';

export default function Seo({ title, description, image, type = 'website' }) {
    const { site } = usePage().props;

    const fullTitle = title ? `${title} · ${site.name}` : site.seo.title || site.name;
    const desc = description || site.seo.description;
    const img = image || site.seo.image;

    return (
        <Head>
            <title>{fullTitle}</title>
            {desc && <meta head-key="description" name="description" content={desc} />}
            <meta head-key="og:title" property="og:title" content={fullTitle} />
            <meta head-key="og:type" property="og:type" content={type} />
            {desc && <meta head-key="og:description" property="og:description" content={desc} />}
            {img && <meta head-key="og:image" property="og:image" content={img} />}
            <meta head-key="twitter:card" name="twitter:card" content={img ? 'summary_large_image' : 'summary'} />
        </Head>
    );
}

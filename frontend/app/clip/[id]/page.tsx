import { Metadata, ResolvingMetadata } from 'next';

type Props = {
    params: { id: string }
};

interface SiteSettings {
    site_name: string;
    logo: string | null;
    primary_color: string;
    secondary_color: string;
}

async function getData(id: string) {
    const apiBase = process.env.NEXT_PUBLIC_API_URL || "http://localhost:8001/api";
    try {
        const [clipRes, settingsRes] = await Promise.all([
            fetch(`${apiBase}/clip/${id}`, { cache: 'no-store' }),
            fetch(`${apiBase}/settings`, { cache: 'no-store' })
        ]);

        const clip = clipRes.ok ? await clipRes.json() : null;
        const settings: SiteSettings = settingsRes.ok ? await settingsRes.json() : {
            site_name: 'ePaper Live',
            logo: null,
            primary_color: '#EF4444',
            secondary_color: '#1F2937'
        };

        return { clip, settings };
    } catch (e) {
        return { clip: null, settings: null };
    }
}

export async function generateMetadata(
    { params }: Props,
    parent: ResolvingMetadata
): Promise<Metadata> {
    const id = (await params).id;
    const { clip, settings } = await getData(id);
    const siteName = settings?.site_name || 'ePaper';

    if (!clip) return { title: 'Clip Not Found' };

    return {
        title: `${clip.title} - ${siteName}`,
        description: clip.description || `Read this news clip from ${siteName}.`,
        openGraph: {
            title: `${clip.title} - ${siteName}`,
            description: clip.description || `Read this news clip from ${siteName}.`,
            images: [clip.image_url], // Make sure backend returns full URL
            type: 'article',
            siteName: siteName,
        },
        twitter: {
            card: 'summary_large_image',
            title: clip.title,
            description: clip.description,
            images: [clip.image_url],
        }
    };
}

export default async function ClipPage({ params }: Props) {
    const id = (await params).id;
    const { clip, settings } = await getData(id);

    if (!clip || !settings) {
        return <div className="min-h-screen bg-gray-900 text-white flex items-center justify-center">Clip Not Found</div>;
    }

    const frontendUrl = process.env.NEXT_PUBLIC_APP_URL || "http://localhost:3000";
    const shareUrl = `${frontendUrl}/clip/${id}`;

    return (
        <div className="min-h-screen bg-gray-50 flex flex-col font-sans">
            {/* Header */}
            <header className="bg-white shadow-sm sticky top-0 z-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <div className="flex-shrink-0 flex items-center gap-4">
                        {settings.logo ? (
                            <img src={`http://localhost:8001/storage/${settings.logo}`} alt={settings.site_name} className="h-10 w-auto object-contain" />
                        ) : (
                            <h1 className="text-xl font-bold tracking-tight text-gray-900">
                                {settings.site_name}
                            </h1>
                        )}
                    </div>
                    <a href="/" className="text-sm font-medium hover:underline" style={{ color: settings.primary_color }}>Read Full Paper</a>
                </div>
            </header>

            <main className="flex-grow flex flex-col items-center py-10 px-4">
                <div className="max-w-3xl w-full bg-white shadow-xl rounded-xl overflow-hidden border border-gray-100">

                    {/* Image Container */}
                    <div className="bg-gray-100 relative min-h-[300px] flex items-center justify-center">
                        <img src={clip.image_url} alt={clip.title} className="w-full h-auto max-h-[80vh] object-contain" />
                    </div>

                    {/* Content */}
                    <div className="p-6 md:p-8">
                        <h1 className="text-2xl md:text-3xl font-bold text-gray-900 mb-4">{clip.title}</h1>
                        <p className="text-gray-600 leading-relaxed mb-8">{clip.description}</p>

                        <div className="space-y-4">
                            <h3 className="text-sm font-bold text-gray-400 uppercase tracking-wider">Share this Clip</h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <a
                                    href={`https://wa.me/?text=${encodeURIComponent(clip.title + ' ' + shareUrl)}`}
                                    target="_blank"
                                    className="bg-[#25D366] hover:brightness-105 text-white font-bold py-3 px-6 rounded-lg flex items-center justify-center gap-2 transition-all shadow-sm"
                                >
                                    <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" /></svg>
                                    Share on WhatsApp
                                </a>

                                <a
                                    href="/"
                                    className="bg-gray-900 hover:bg-black text-white font-bold py-3 px-6 rounded-lg flex items-center justify-center gap-2 transition-all shadow-sm"
                                    style={{ backgroundColor: settings.primary_color }}
                                >
                                    Read Full Paper
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="mt-8 text-center text-gray-400 text-sm">
                    © {new Date().getFullYear()} {settings.site_name}. All rights reserved.
                </div>
            </main>
        </div>
    );
}

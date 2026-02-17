import { Metadata } from 'next';
import Link from 'next/link';
import { notFound } from 'next/navigation';

interface ArticleData {
    id: number;
    title: string;
    slug: string;
    description: string;
    content: string;
    image_url: string;
    page_image_url: string;
    edition_date: string;
    edition_name: string;
    page_number: number;
    views: number;
    site_name?: string;
    brand_website?: string;
}

// Fetch data server-side
async function getArticle(slug: string): Promise<ArticleData | null> {
    try {
        // Use 127.0.0.1 to avoid Node 18+ IPv6 header parsing issues on localhost
        const res = await fetch(`http://127.0.0.1:8000/api/clips/${slug}`, {
            cache: 'no-store'
        });
        if (!res.ok) return null;
        return res.json();
    } catch (e) {
        return null;
    }
}

// Generate Metadata for SEO
export async function generateMetadata({ params }: { params: Promise<{ slug: string }> }): Promise<Metadata> {
    const { slug } = await params;
    const article = await getArticle(slug);

    if (!article) {
        return {
            title: 'Article Not Found',
        };
    }

    const title = article.title || `News Clip from ${article.edition_name}`;
    const description = article.description || `Read this article from ${article.edition_name} dated ${article.edition_date}.`;
    const imageUrl = article.image_url || article.page_image_url;

    return {
        title: title,
        description: description,
        openGraph: {
            title: title,
            description: description,
            images: [
                {
                    url: imageUrl,
                    width: 800,
                    height: 600,
                    alt: title,
                },
            ],
            type: 'article',
            publishedTime: article.edition_date,
            siteName: 'ePaper Live',
        },
        twitter: {
            card: 'summary_large_image',
            title: title,
            description: description,
            images: [imageUrl],
        },
    };
}

export default async function ArticlePage({ params }: { params: Promise<{ slug: string }> }) {
    const { slug } = await params;
    const article = await getArticle(slug);

    if (!article) {
        notFound();
    }

    const displayImage = article.image_url || article.page_image_url;

    return (
        <div className="min-h-screen bg-gray-100 flex flex-col items-center py-10 px-4">
            <div className="max-w-4xl w-full bg-white rounded-xl shadow-2xl overflow-hidden">

                {/* Header */}
                <div className="bg-red-600 p-4 text-white flex justify-between items-center">
                    <Link href="/" className="font-bold text-xl tracking-wider hover:opacity-80">
                        {article.site_name || "EPAPER LIVE"}
                    </Link>
                    <span className="text-sm opacity-90">{article.edition_date}</span>
                </div>

                <div className="grid md:grid-cols-3 gap-8 p-6">

                    {/* Main Content (Image) */}
                    <div className="md:col-span-2 bg-gray-50 flex items-center justify-center border rounded-lg overflow-hidden relative min-h-[400px]">
                        {/* eslint-disable-next-line @next/next/no-img-element */}
                        <img
                            src={displayImage}
                            alt={article.title || "News Clip"}
                            className="w-full h-auto max-h-[80vh] object-contain"
                        />
                    </div>

                    {/* Sidebar: Details & Share */}
                    <div className="flex flex-col gap-6">
                        {/* Title and Description Removed as per request */}

                        {/* Share Actions */}
                        <div className="space-y-3 pt-4 border-t border-gray-100">
                            <h3 className="font-bold text-gray-900 text-sm uppercase tracking-wide">Share via</h3>

                            <a
                                href={`https://wa.me/?text=${encodeURIComponent(article.title + " - Read more: ")} ${'http://localhost:3000/article/' + article.slug}`}
                                target="_blank"
                                className="flex items-center justify-center gap-3 w-full py-3 bg-[#25D366] hover:bg-[#20bd5a] text-white rounded-lg font-bold transition-all shadow-md hover:shadow-lg"
                            >
                                <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" /></svg>
                                WhatsApp
                            </a>

                            <div className="grid grid-cols-2 gap-3">
                                <a
                                    href={`https://twitter.com/intent/tweet?text=${encodeURIComponent(article.title)}&url=${'http://localhost:3000/article/' + article.slug}`}
                                    target="_blank"
                                    className="flex items-center justify-center gap-2 py-2 bg-black text-white rounded font-medium hover:opacity-80 transition"
                                >
                                    X (Twitter)
                                </a>
                                <a
                                    href={`https://www.facebook.com/sharer/sharer.php?u=${'http://localhost:3000/article/' + article.slug}`}
                                    target="_blank"
                                    className="flex items-center justify-center gap-2 py-2 bg-[#1877F2] text-white rounded font-medium hover:bg-blue-700 transition"
                                >
                                    Facebook
                                </a>
                            </div>

                            <a
                                href={displayImage}
                                download
                                className="block w-full text-center py-2 border border-gray-300 rounded text-gray-600 hover:bg-gray-50 transition mt-4"
                            >
                                Download Image
                            </a>
                        </div>

                        <div className="mt-8 pt-4 border-t border-gray-100 flex items-center justify-center">
                            <Link href="/" className="text-red-600 font-bold hover:underline flex items-center gap-2">
                                <span>View Full Newspaper</span>
                                <span>→</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

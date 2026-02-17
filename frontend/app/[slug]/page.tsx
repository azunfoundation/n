"use client";

import { useEffect, useState, use } from "react";
import { notFound } from "next/navigation";
import Header from "../components/Header";
import Footer from "../components/Footer";
import SubscriptionModal from "../components/SubscriptionModal";

interface StaticPage {
    title: string;
    content: string;
    updated_at: string;
}

interface SiteSettings {
    site_name: string;
    logo: string | null;
    primary_color: string;
    secondary_color: string;
    enable_plans?: boolean;
    enable_ads?: boolean;
    enable_static_pages?: boolean;
    enable_public_login?: boolean;
    enable_public_subscription?: boolean;
}

export default function StaticPageComponent({ params }: { params: Promise<{ slug: string }> }) {
    const { slug } = use(params);
    const [page, setPage] = useState<StaticPage | null>(null);
    const [loading, setLoading] = useState(true);
    const [siteSettings, setSiteSettings] = useState<SiteSettings>({
        site_name: 'ePaper Live',
        logo: null,
        primary_color: '#EF4444',
        secondary_color: '#1F2937'
    });
    const [isSubscribing, setIsSubscribing] = useState(false);

    useEffect(() => {
        async function fetchData() {
            try {
                const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

                // Fetch page and settings in parallel
                const [pageRes, settingsRes] = await Promise.all([
                    fetch(`${apiUrl}/static-pages/${slug}`),
                    fetch(`${apiUrl}/settings`)
                ]);

                // Handle Page
                if (!pageRes.ok) {
                    if (pageRes.status === 404) {
                        setPage(null);
                    } else {
                        console.error('Failed to fetch page');
                    }
                } else {
                    setPage(await pageRes.json());
                }

                // Handle Settings
                if (settingsRes.ok) {
                    setSiteSettings(await settingsRes.json());
                }

            } catch (error) {
                console.error(error);
            } finally {
                setLoading(false);
            }
        }
        if (slug) {
            fetchData();
        }
    }, [slug]);

    if (loading) return <div className="min-h-screen flex items-center justify-center">Loading...</div>;
    if (!page) return notFound();

    return (
        <div className="min-h-screen bg-gray-50 dark:bg-zinc-900 flex flex-col font-sans">
            <Header siteSettings={siteSettings} onSubscribe={() => setIsSubscribing(true)} />

            <main className="flex-grow max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
                <h1 className="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-8 pb-4 border-b border-gray-200 dark:border-zinc-700">{page.title}</h1>
                <div className="prose prose-lg dark:prose-invert max-w-none" dangerouslySetInnerHTML={{ __html: page.content }}></div>
            </main>

            <Footer siteSettings={siteSettings} />

            {isSubscribing && <SubscriptionModal onClose={() => setIsSubscribing(false)} />}
        </div>
    );
}

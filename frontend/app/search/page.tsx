"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import SearchBar from "../components/SearchBar";

interface SearchResults {
    editions: {
        id: number;
        name: string;
        region_slug: string | null;
        publish_date: string;
        thumbnail: string | null;
    }[];
    regions: {
        id: number;
        name: string;
        slug: string;
    }[];
}

interface SiteSettings {
    site_name: string;
    logo: string | null;
    primary_color: string;
    secondary_color: string;
}

export default function SearchPage() {
    const [query, setQuery] = useState('');
    const [results, setResults] = useState<SearchResults>({ editions: [], regions: [] });
    const [loading, setLoading] = useState(false);
    const [siteSettings, setSiteSettings] = useState<SiteSettings>({
        site_name: 'ePaper Live',
        logo: null,
        primary_color: '#EF4444',
        secondary_color: '#1F2937'
    });

    useEffect(() => {
        const params = new URLSearchParams(window.location.search);
        const q = params.get('q');
        setQuery(q || '');

        async function fetchSettings() {
            try {
                const res = await fetch("http://localhost:8001/api/settings");
                if (res.ok) setSiteSettings(await res.json());
            } catch (e) { console.error(e); }
        }
        fetchSettings();

        if (q) {
            setLoading(true);
            fetch(`http://localhost:8000/api/search?q=${encodeURIComponent(q)}`)
                .then(res => res.json())
                .then(data => setResults(data))
                .catch(err => console.error(err))
                .finally(() => setLoading(false));
        }
    }, [typeof window !== 'undefined' ? window.location.search : '']); // Listen to URL changes

    return (
        <div className="min-h-screen bg-gray-50 flex flex-col font-sans" style={{ '--primary': siteSettings.primary_color } as React.CSSProperties}>

            {/* Header */}
            <header className="bg-white shadow-sm sticky top-0 z-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                    <div className="flex-shrink-0 flex items-center gap-4">
                        <Link href="/">
                            {siteSettings.logo ? (
                                <img src={`http://localhost:8001/storage/${siteSettings.logo}`} alt={siteSettings.site_name} className="h-10 w-auto object-contain" />
                            ) : (
                                <h1 className="text-xl font-bold tracking-tight text-gray-900 hidden sm:block">
                                    {siteSettings.site_name}
                                </h1>
                            )}
                        </Link>
                    </div>

                    <div className="flex-1 max-w-lg">
                        <SearchBar primaryColor={siteSettings.primary_color} />
                    </div>

                    <nav className="hidden md:flex gap-6">
                        <Link href="/" className="text-gray-900 font-medium hover:text-[var(--primary)] text-sm">Home</Link>
                    </nav>
                </div>
            </header>

            <main className="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-2xl font-bold text-gray-900 mb-6">Search Results for "{query}"</h1>

                {loading ? (
                    <div className="flex justify-center py-12">
                        <div className="animate-spin rounded-full h-10 w-10 border-b-2" style={{ borderColor: siteSettings.primary_color }}></div>
                    </div>
                ) : (
                    <div className="space-y-10">

                        {/* Regions Found */}
                        {results.regions.length > 0 && (
                            <section>
                                <h2 className="text-lg font-bold text-gray-800 uppercase tracking-wide mb-4 border-b pb-2">Regions</h2>
                                <div className="flex flex-wrap gap-3">
                                    {results.regions.map(region => (
                                        <Link
                                            key={region.id}
                                            href={`/read?region=${region.slug}`}
                                            className="px-4 py-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:border-[var(--primary)] hover:text-[var(--primary)] transition-colors font-medium text-gray-700"
                                        >
                                            {region.name}
                                        </Link>
                                    ))}
                                </div>
                            </section>
                        )}

                        {/* Editions Found */}
                        {results.editions.length > 0 && (
                            <section>
                                <h2 className="text-lg font-bold text-gray-800 uppercase tracking-wide mb-4 border-b pb-2">Editions</h2>
                                <div className="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                                    {results.editions.map(edition => (
                                        <Link
                                            key={edition.id}
                                            href={`/read?region=${edition.region_slug}&date=${edition.publish_date}`}
                                            className="group block"
                                        >
                                            <div className="bg-gray-200 rounded-lg overflow-hidden aspect-[0.7] relative shadow-md group-hover:shadow-xl transition-all border border-gray-200 group-hover:border-[var(--primary)]">
                                                {edition.thumbnail ? (
                                                    <img
                                                        src={`http://localhost:8001/storage/${edition.thumbnail}`}
                                                        alt={edition.name}
                                                        className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                                    />
                                                ) : (
                                                    <div className="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100 text-xs">No Preview</div>
                                                )}
                                            </div>
                                            <h3 className="font-bold text-gray-900 text-sm mt-3 truncate">{edition.name}</h3>
                                            <p className="text-xs text-gray-500">{new Date(edition.publish_date).toLocaleDateString()}</p>
                                        </Link>
                                    ))}
                                </div>
                            </section>
                        )}

                        {results.editions.length === 0 && results.regions.length === 0 && (
                            <div className="text-center py-12 text-gray-500">
                                <p className="text-lg">No results found matching your query.</p>
                                <p className="text-sm mt-2">Try searching for a city name (e.g., "Hyderabad") or a date (e.g., "2026-01-29").</p>
                            </div>
                        )}
                    </div>
                )}
            </main>
        </div>
    );
}

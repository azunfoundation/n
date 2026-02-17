"use client";

import { useState } from 'react';
import { useRouter } from 'next/navigation';

export default function SearchBar({ primaryColor = '#EF4444' }: { primaryColor?: string }) {
    const [query, setQuery] = useState('');
    const router = useRouter();

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        if (query.trim()) {
            router.push(`/search?q=${encodeURIComponent(query)}`);
        }
    };

    return (
        <form onSubmit={handleSearch} className="relative w-full max-w-sm group">
            <input
                type="text"
                value={query}
                onChange={(e) => setQuery(e.target.value)}
                placeholder="Search editions or regions..."
                className="w-full pl-5 pr-12 py-2.5 rounded-full border border-gray-200 dark:border-zinc-700 bg-gray-100 dark:bg-zinc-800 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:bg-white dark:focus:bg-zinc-900 transition-all duration-300 shadow-sm hover:shadow-md"
                style={{ '--tw-ring-color': primaryColor } as React.CSSProperties}
            />
            <button
                type="submit"
                className="absolute right-1 top-1 h-8 w-8 flex items-center justify-center rounded-full text-gray-500 dark:text-gray-400 hover:text-white transition-colors"
                style={{ backgroundColor: query.trim() ? primaryColor : 'transparent' }}
            >
                <svg className={`h-4 w-4 ${query.trim() ? 'text-white' : ''}`} fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
    );

}

"use client";

import Link from "next/link";
import SearchBar from "./SearchBar";
import { SunIcon, MoonIcon } from "@heroicons/react/24/outline";
import { useTheme } from "next-themes";
import { useEffect, useState } from "react";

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

interface HeaderProps {
    siteSettings: SiteSettings;
    onSubscribe: () => void;
}

export default function Header({ siteSettings, onSubscribe }: HeaderProps) {
    const { theme, setTheme } = useTheme();
    const [mounted, setMounted] = useState(false);

    useEffect(() => {
        setMounted(true);
    }, []);

    const primaryColor = siteSettings.primary_color;

    return (
        <header className="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-200 dark:border-zinc-800">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <Link href="/" className="flex-shrink-0 flex items-center gap-3 group">
                    {siteSettings.logo ? (
                        <img src={`http://localhost:8000/storage/${siteSettings.logo}`} alt={siteSettings.site_name} className="h-8 md:h-10 w-auto object-contain" />
                    ) : (
                        <div className="flex items-center gap-2">
                            <div className="h-8 w-8 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg transform group-hover:rotate-3 transition-transform" style={{ backgroundColor: primaryColor }}>
                                {siteSettings.site_name.charAt(0)}
                            </div>
                            <h1 className="text-xl md:text-2xl font-bold tracking-tight text-gray-900 dark:text-gray-100">
                                {siteSettings.site_name}
                            </h1>
                        </div>
                    )}
                </Link>

                {/* Desktop Search */}
                <div className="flex-1 max-w-lg hidden md:block mx-8">
                    <SearchBar primaryColor={primaryColor} />
                </div>

                <div className="flex items-center gap-4">
                    <nav className="hidden md:flex gap-6 items-center mr-4">
                        {siteSettings.enable_static_pages !== false && (
                            <Link href="/about" className="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors">About</Link>
                        )}
                    </nav>

                    <button
                        onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
                        className="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-zinc-800 transition-colors text-gray-500 dark:text-gray-400"
                        aria-label="Toggle Theme"
                    >
                        {mounted && theme === 'dark' ? <SunIcon className="h-5 w-5" /> : <MoonIcon className="h-5 w-5" />}
                    </button>

                    {siteSettings.enable_public_login !== false && (
                        /* Check for token only on client side to avoid hydration mismatch, or just link to login */
                        <Link href="/login" className="hidden sm:inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all">
                            Login
                        </Link>
                    )}

                    {siteSettings.enable_public_subscription !== false && (
                        <button
                            onClick={onSubscribe}
                            className="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all transform hover:scale-105"
                            style={{ backgroundColor: primaryColor, '--tw-ring-color': primaryColor } as React.CSSProperties}
                        >
                            Subscribe
                        </button>
                    )}

                    {/* Mobile Menu Button */}
                    <button
                        className="md:hidden p-2 text-gray-600 dark:text-gray-300"
                        onClick={() => document.getElementById('mobile-menu')?.classList.toggle('hidden')}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-6 h-6">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>

            {/* Mobile Menu Drawer */}
            <div id="mobile-menu" className="hidden md:hidden border-t border-gray-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 absolute w-full left-0 shadow-lg">
                <div className="p-4 space-y-4">
                    <SearchBar primaryColor={primaryColor} />
                    <nav className="flex flex-col gap-4">
                        {siteSettings.enable_static_pages !== false && (
                            <Link href="/about" className="text-gray-600 dark:text-gray-300 hover:text-[var(--primary)] font-medium">About</Link>
                        )}

                        {siteSettings.enable_public_login !== false && (
                            <Link href="/login" className="text-gray-700 dark:text-gray-200 font-medium hover:text-[var(--primary)]">Login</Link>
                        )}

                        {siteSettings.enable_public_subscription !== false && (
                            <button
                                onClick={onSubscribe}
                                className="w-full py-2 rounded-lg text-white font-medium shadow-md"
                                style={{ backgroundColor: primaryColor }}
                            >
                                Subscribe
                            </button>
                        )}
                    </nav>
                </div>
            </div>
        </header>
    );
}

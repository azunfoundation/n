"use client";

import { useEffect, useState } from "react";
import { usePathname } from "next/navigation";

interface NewsItem {
    id: number;
    title: string;
    url: string | null;
}

export default function BreakingNewsTicker() {
    const [news, setNews] = useState<NewsItem[]>([]);

    const [enabled, setEnabled] = useState(true);

    useEffect(() => {
        const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

        // Fetch Settings first to check if news is enabled
        fetch(`${apiUrl}/settings`)
            .then(res => res.json())
            .then(settings => {
                if (settings.enable_news === false) {
                    setEnabled(false);
                } else {
                    // Only fetch news if enabled
                    fetch(`${apiUrl}/breaking-news`)
                        .then((res) => res.json())
                        .then((data) => setNews(data))
                        .catch((err) => console.error("Failed to fetch breaking news", err));
                }
            })
            .catch(err => console.error("Failed to fetch settings", err));
    }, []);

    const pathname = usePathname();

    if (!enabled || news.length === 0 || pathname?.startsWith('/read')) return null;

    return (
        <div className="bg-red-600 text-white overflow-hidden py-2 relative z-50">
            <div className="whitespace-nowrap animate-marquee flex space-x-8">
                {news.map((item) => (
                    <span key={item.id} className="font-bold text-sm md:text-base inline-block">
                        🚨 {item.title}
                        {item.url && (
                            <a
                                href={item.url}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="underline ml-2 text-white hover:text-gray-200"
                            >
                                Read More
                            </a>
                        )}
                    </span>
                ))}
                {/* Duplicate for seamless loop if needed, though CSS animation usually handles it */}
            </div>
            <style jsx>{`
        .animate-marquee {
          display: inline-block;
          padding-left: 100%;
          animation: marquee 30s linear infinite;
        }
        @keyframes marquee {
          0% { transform: translateX(0); }
          100% { transform: translateX(-100%); }
        }
        .animate-marquee:hover {
          animation-play-state: paused;
        }
      `}</style>
        </div>
    );
}

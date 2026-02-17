"use client";

import { useEffect, useState } from "react";
import Image from "next/image";

interface Ad {
    id: number;
    image_url: string;
    target_url: string | null;
    title: string | null;
    width: number;
    height: number;
}

interface AdSlotProps {
    zoneId: string;
    className?: string;
}

export default function AdSlot({ zoneId, className = "" }: AdSlotProps) {
    const [ads, setAds] = useState<Ad[]>([]);
    const [currentAd, setCurrentAd] = useState<Ad | null>(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchAds = async () => {
            const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';
            try {
                const res = await fetch(`${apiUrl}/ads/${zoneId}`);
                if (res.ok) {
                    const data = await res.json();
                    setAds(data);
                    if (data.length > 0) {
                        // Pick a random ad
                        const randomAd = data[Math.floor(Math.random() * data.length)];
                        setCurrentAd(randomAd);
                    }
                }
            } catch (error) {
                console.error("Failed to fetch ads for zone:", zoneId, error);
            } finally {
                setLoading(false);
            }
        };

        fetchAds();
    }, [zoneId]);

    const handleClick = async () => {
        if (!currentAd) return;

        // Fire and forget click tracking
        try {
            const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';
            fetch(`${apiUrl}/ads/${currentAd.id}/click`, {
                method: "POST",
            });
        } catch (e) {
            // Ignore error
        }
    };

    if (loading || !currentAd) {
        return null; // Or a placeholder if desired
    }

    return (
        <div className={`flex justify-center items-center my-4 ${className}`}>
            <span className="text-[10px] text-gray-400 uppercase tracking-widest absolute -mt-6 mr-full">Advertisement</span>
            <a
                href={currentAd.target_url || "#"}
                target="_blank"
                rel="noopener noreferrer"
                onClick={handleClick}
                className="block relative transition-transform hover:scale-[1.01] duration-300"
            >
                <img
                    src={currentAd.image_url}
                    alt={currentAd.title || "Advertisement"}
                    className="max-w-full h-auto rounded-md shadow-sm border border-gray-100"
                    style={{ maxHeight: '250px' }}
                />
            </a>
        </div>
    );
}

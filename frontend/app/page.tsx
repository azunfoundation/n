"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import SubscriptionModal from "./components/SubscriptionModal";
import SearchBar from "./components/SearchBar";
import AdSlot from "../components/ads/AdSlot";
import Header from "./components/Header";
import Footer from "./components/Footer";
import { useTheme } from "next-themes";
import { SunIcon, MoonIcon } from "@heroicons/react/24/outline";

interface RegionGrid {
  region: string; // Parent Name "Andhra Pradesh"
  editions: { // Child Editions
    region_name: string; // "Eluru District"
    region_slug: string;
    edition_id: number;
    publish_date: string;
    thumbnail: string | null;
  }[];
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

export default function LandingPage() {
  const [gridData, setGridData] = useState<RegionGrid[]>([]);
  const [loading, setLoading] = useState(true);
  const [siteSettings, setSiteSettings] = useState<SiteSettings>({
    site_name: 'ePaper Live',
    logo: null,
    primary_color: '#EF4444',
    secondary_color: '#1F2937'
  });
  const [isSubscribing, setIsSubscribing] = useState(false);
  const [mounted, setMounted] = useState(false);
  const { theme, setTheme } = useTheme();

  useEffect(() => {
    setMounted(true);
    const apiBase = "http://localhost:8000/api";

    async function fetchData() {
      try {
        const [gridRes, settingsRes] = await Promise.all([
          fetch(`${apiBase}/home-grid`),
          fetch(`${apiBase}/settings`)
        ]);

        if (gridRes.ok) setGridData(await gridRes.json());
        if (settingsRes.ok) setSiteSettings(await settingsRes.json());

      } catch (e) {
        console.error("Failed to fetch home data", e);
      } finally {
        setLoading(false);
      }
    }
    fetchData();
  }, []);

  // Safe color for inline styles
  const primaryColor = siteSettings.primary_color;

  return (
    <div className="min-h-screen bg-gray-50 dark:bg-zinc-900 flex flex-col font-sans transition-colors duration-300">

      <Header siteSettings={siteSettings} onSubscribe={() => setIsSubscribing(true)} />



      {/* Main Content */}
      <main className="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        {siteSettings.enable_ads !== false && <div className="flex justify-center mb-12"><AdSlot zoneId="home_header" /></div>}

        {loading ? (
          <div className="flex justify-center items-center h-64">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-red-500"></div>
          </div>
        ) : (
          <div className="space-y-12">
            {gridData.map((section) => (
              <section key={section.region} className="space-y-6">
                <div className="flex items-center gap-4">
                  <div className="h-8 w-1 bg-red-500 rounded-full"></div>
                  <h2 className="text-2xl font-bold text-gray-900 dark:text-gray-100 uppercase tracking-wide">{section.region}</h2>
                </div>

                {section.editions.length === 0 ? (
                  <div className="text-center py-12 bg-white dark:bg-zinc-800 rounded-2xl border border-dashed border-gray-300 dark:border-zinc-700">
                    <p className="text-gray-400">No active editions for this region.</p>
                  </div>
                ) : (
                  <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    {section.editions.map((edition) => (
                      <Link
                        key={edition.edition_id}
                        href={`/read?region=${edition.region_slug}`}
                        className="group relative"
                      >
                        <div className="aspect-[3/4] bg-gray-200 dark:bg-zinc-800 rounded-xl overflow-hidden shadow-md group-hover:shadow-2xl transition-all duration-300 group-hover:-translate-y-2 border border-gray-100 dark:border-zinc-700">
                          {edition.thumbnail ? (
                            <img
                              src={edition.thumbnail.startsWith('http') ? edition.thumbnail : `http://localhost:8000/storage/${edition.thumbnail}`}
                              alt={edition.region_name}
                              className="w-full h-full object-cover"
                              loading="lazy"
                            />
                          ) : (
                            <div className="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-100 dark:bg-zinc-900 p-4 text-center">
                              <span className="text-xs">No Preview</span>
                            </div>
                          )}
                          <div className="absolute inset-0 flex items-center justify-center opacity-100 sm:opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-black/10 group-hover:bg-black/20">
                            <span className="bg-red-600 text-white text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full shadow-lg transform scale-100 group-hover:scale-105 transition-transform">Read Now</span>
                          </div>
                        </div>
                        <div className="mt-3">
                          <h4 className="font-semibold text-gray-900 dark:text-gray-100 text-sm truncate">{edition.region_name}</h4>
                          <p className="text-xs text-gray-500 dark:text-gray-400">{new Date(edition.publish_date).toLocaleDateString()}</p>
                        </div>
                      </Link>
                    ))}
                  </div>
                )}
              </section>
            ))}
          </div>
        )}

        {siteSettings.enable_ads !== false && <div className="flex justify-center mt-16"><AdSlot zoneId="home_footer" /></div>}
      </main>

      <Footer siteSettings={siteSettings} />

      {isSubscribing && <SubscriptionModal onClose={() => setIsSubscribing(false)} />}
    </div>
  );
}

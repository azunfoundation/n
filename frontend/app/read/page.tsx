"use client";

import { useEffect, useState, useRef } from "react";
// Adjust imports for new path
import MyFlipbook, { PageData, FlipbookHandle } from "../components/MyFlipbook";
import ClipperModal from "../components/ClipperModal";
import ShareClipModal from "../components/ShareClipModal"; // Updated Import

import SubscriptionModal from "../components/SubscriptionModal";
import SearchBar from "../components/SearchBar";
import Link from "next/link"; // For back to home
import AdSlot from "../../components/ads/AdSlot";

interface Region {
    id: number;
    name: string;
    slug: string;
    children: Region[];
}

interface SiteSettings {
    site_name: string;
    logo: string | null;
    primary_color: string;
    secondary_color: string;
    enable_plans?: boolean;
    enable_ads?: boolean;
}

export default function ReaderPage() {
    const [pages, setPages] = useState<PageData[]>([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const [pdfPath, setPdfPath] = useState<string | null>(null);

    const [siteSettings, setSiteSettings] = useState<SiteSettings>({
        site_name: 'ePaper Live',
        logo: null,
        primary_color: '#EF4444',
        secondary_color: '#1F2937'
    });

    const [dates, setDates] = useState<string[]>([]);
    const [regions, setRegions] = useState<Region[]>([]);

    const [selectedDate, setSelectedDate] = useState<string>('');
    // Initialize region from URL if possible, defaults to Main later or handled by effect
    const [selectedRegion, setSelectedRegion] = useState<string>('');

    const [currentPageIndex, setCurrentPageIndex] = useState(0);

    const [isSubscribing, setIsSubscribing] = useState(false);
    const [showGrid, setShowGrid] = useState(false);
    const [showRegionDrawer, setShowRegionDrawer] = useState(false);
    const [clipUrl, setClipUrl] = useState<string | null>(null);
    const [zoomLevel, setZoomLevel] = useState(1);

    // New Feature State
    const [showClips, setShowClips] = useState(false);
    const [activeClipperPage, setActiveClipperPage] = useState<PageData | null>(null);
    const [isCropping, setIsCropping] = useState(false); // New inline crop state
    const [shareClipUrl, setShareClipUrl] = useState<string | null>(null); // Url for ShareClipModal
    const [clipperInitialData, setClipperInitialData] = useState<{ url: string, id: number, isArticle?: boolean } | null>(null);

    const handleCropComplete = async (cropData: { page_id: number, x: number, y: number, width: number, height: number }) => {
        setIsCropping(false); // Stop cropping mode
        try {
            const res = await fetch('http://localhost:8000/api/free-crop', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(cropData)
            });
            const data = await res.json();
            if (data.public_url) {
                setShareClipUrl(data.public_url); // Open Share Modal
            }
        } catch (e) {
            console.error("Free Crop Error", e);
            alert("Failed to create crop");
        }
    };

    const handleClipClick = async (page: PageData, clip: any) => {
        // If it's a pre-defined Article Clip with a slug, use the SEO page.
        if (clip.slug) {
            const articleUrl = `${window.location.origin}/article/${clip.slug}`;
            // Pass the Article URL as the "Share URL", and ID for reference
            setClipperInitialData({ url: articleUrl, id: clip.id, isArticle: true });
            setActiveClipperPage(page);
            return;
        }

        try {
            const res = await fetch('http://localhost:8000/api/clips/crop', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    page_id: page.id,
                    x: clip.x,
                    y: clip.y,
                    width: clip.width,
                    height: clip.height
                })
            });
            const data = await res.json();
            if (data.public_url) {
                setClipperInitialData({ url: data.public_url, id: data.clip_id });
                setActiveClipperPage(page);
            }
        } catch (e) {
            console.error("Clip Gen Error", e);
            alert("Failed to generate clip");
        }
    };

    const flipbookRef = useRef<FlipbookHandle>(null);

    const handleZoom = (delta: number) => {
        setZoomLevel(prev => Math.min(Math.max(0.5, prev + delta), 2.5));
    };

    const handlePageChange = (idx: number) => {
        setCurrentPageIndex(idx);
        const url = new URL(window.location.href);
        url.searchParams.set('page', (idx + 1).toString());
        window.history.replaceState({}, '', url.toString());
    };

    const [mounted, setMounted] = useState(false);
    useEffect(() => {
        setMounted(true);
        // Initial params
        const params = new URLSearchParams(window.location.search);
        const regionParam = params.get('region');
        const dateParam = params.get('date');

        // If region param exists, set it. Otherwise 'Main' default will be used in fetch logic if empty
        if (regionParam) setSelectedRegion(regionParam);
        else setSelectedRegion('Main');

        if (dateParam) setSelectedDate(dateParam);
    }, []);

    useEffect(() => {
        if (!mounted) return;
        const apiBase = "http://localhost:8000/api";

        async function fetchFilters() {
            try {
                const [datesRes, regionsRes, settingsRes] = await Promise.all([
                    fetch(`${apiBase}/editions/dates`),
                    fetch(`${apiBase}/editions/regions`),
                    fetch(`${apiBase}/settings`)
                ]);

                if (datesRes.ok) setDates(await datesRes.json());
                if (regionsRes.ok) setRegions(await regionsRes.json());
                if (settingsRes.ok) setSiteSettings(await settingsRes.json());
            } catch (e) { console.error("Filter Fetch Error", e); }
        }

        async function fetchEdition() {
            if (!selectedRegion) return; // Wait for region
            setLoading(true);
            setError(null);
            setPdfPath(null);
            try {
                let url = `${apiBase}/latest-edition?region=${selectedRegion}`;
                if (selectedDate) {
                    url = `${apiBase}/edition/${selectedDate}?region=${selectedRegion}`;
                }

                const res = await fetch(url);
                if (!res.ok) throw new Error("Edition Not Found");

                const data = await res.json();
                setPdfPath(data.pdf_path);

                if (!selectedDate && data.publish_date) {
                    setSelectedDate(data.publish_date.split('T')[0]);
                }

                const formattedPages: PageData[] = data.pages.map((p: any) => ({
                    id: p.id,
                    page_number: p.page_number,
                    url: `http://localhost:8000/storage/${p.image_path}`,
                    width: p.width || 1000,
                    height: p.height || 1400,
                    clips: p.article_clips || []
                }));

                setPages(formattedPages);

                const urlPage = new URLSearchParams(window.location.search).get('page');
                if (urlPage) {
                    const pIdx = parseInt(urlPage) - 1;
                    if (pIdx >= 0 && pIdx < formattedPages.length) {
                        setTimeout(() => {
                            flipbookRef.current?.goToPage(pIdx);
                            setCurrentPageIndex(pIdx);
                        }, 1000);
                    }
                }

            } catch (err) {
                console.error(err);
                setError(`No edition found for ${selectedRegion} on this date.`);
                setPages([]);
            } finally {
                setLoading(false);
            }
        }

        async function checkSubscription() {
            try {
                // Fetch settings first to see if plans are enabled
                const settingsRes = await fetch("http://localhost:8000/api/settings");
                if (settingsRes.ok) {
                    const settings = await settingsRes.json();
                    if (settings.enable_plans === false) {
                        return; // Plans disabled, allow access
                    }
                }

                const token = localStorage.getItem("token");

                if (!token) {
                    // If plans are enabled and no token, redirect to login/subscribe
                    window.location.href = "/login";
                    return;
                }

                const res = await fetch("http://localhost:8000/api/subscription/status", {
                    headers: {
                        "Authorization": `Bearer ${token}`
                    }
                });

                if (res.ok) {
                    const data = await res.json();
                    if (!data.active) {
                        window.location.href = "/subscribe";
                    }
                } else if (res.status === 401) {
                    window.location.href = "/login";
                }
            } catch (e) {
                console.error("Sub Check Failed", e);
            }
        }

        fetchFilters();
        fetchEdition();
        checkSubscription();
    }, [selectedDate, selectedRegion, mounted]);

    if (!mounted) return <div className="min-h-screen bg-black" />;

    const isReady = !loading && pages.length > 0;

    return (
        <main className="min-h-screen bg-black relative flex flex-col font-sans overflow-hidden"
            style={{
                '--primary': siteSettings.primary_color,
                '--secondary': siteSettings.secondary_color
            } as React.CSSProperties}>

            {/* Header */}
            <header className="fixed top-0 w-full z-40 bg-black/90 text-white backdrop-blur-sm shadow-md h-16 flex items-center justify-between px-6 border-b border-gray-800">
                <div className="flex items-center gap-4">
                    {/* Back to Home Button */}
                    <Link href="/" className="flex items-center gap-2 text-gray-300 hover:text-white transition-colors mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor" className="w-5 h-5">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                        <span className="hidden md:inline text-sm font-medium">Home</span>
                    </Link>

                    <button onClick={() => setShowRegionDrawer(true)} className="md:hidden text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-6 h-6">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    {siteSettings.logo ? (
                        <img src={`http://localhost:8000/storage/${siteSettings.logo}`} alt={siteSettings.site_name} className="h-8 md:h-10 object-contain" />
                    ) : (
                        <h1 className="text-lg md:text-xl font-bold tracking-wider truncate max-w-[150px] md:max-w-none">
                            {siteSettings.site_name.split(' ')[0]} <span style={{ color: siteSettings.primary_color }}>{siteSettings.site_name.split(' ').slice(1).join(' ')}</span>
                        </h1>
                    )}
                </div>

                <div className="hidden lg:block w-64 mx-4">
                    <SearchBar primaryColor={siteSettings.primary_color} />
                </div>

                <div className="flex items-center gap-4">
                    <button
                        onClick={() => setShowRegionDrawer(true)}
                        className="hidden md:flex items-center gap-2 bg-gray-800 hover:bg-gray-700 text-white border border-gray-700 rounded px-4 py-1.5 text-sm transition-colors"
                    >
                        <span style={{ color: siteSettings.primary_color }}>📍</span>
                        <span>{selectedRegion}</span>
                    </button>

                    {/* PDF Download Button */}
                    {pdfPath && (
                        <a
                            href={`http://localhost:8000/storage/${pdfPath}`}
                            download
                            target="_blank"
                            rel="noopener noreferrer"
                            className="hidden lg:flex items-center gap-2 hover:opacity-90 text-white px-3 py-1.5 rounded text-sm transition-colors"
                            style={{ backgroundColor: '#2563EB' }}
                        >
                            <span>PDF</span>
                        </a>
                    )}

                    <div className="hidden md:block">
                        <select
                            value={selectedDate}
                            onChange={(e) => setSelectedDate(e.target.value)}
                            className="bg-gray-800 text-white border border-gray-700 rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-2 cursor-pointer"
                            style={{ '--tw-ring-color': siteSettings.primary_color } as React.CSSProperties}
                        >
                            {dates.map(date => <option key={date} value={date}>{date}</option>)}
                            {!selectedDate && <option value="">Latest</option>}
                        </select>
                    </div>

                    <div className="hidden md:block">
                        {typeof window !== 'undefined' && localStorage.getItem('token') ? (
                            <button
                                onClick={() => {
                                    localStorage.removeItem('token');
                                    window.location.reload();
                                }}
                                className="text-gray-400 hover:text-red-500 font-medium text-sm"
                            >
                                Logout
                            </button>
                        ) : (
                            <Link href="/login" className="text-blue-400 font-medium hover:text-blue-300 text-sm">Login</Link>
                        )}
                    </div>
                </div>
            </header>

            {/* Region Drawer */}
            {showRegionDrawer && (
                <div className="fixed inset-0 z-50 flex">
                    <div className="fixed inset-0 bg-black/80 backdrop-blur-sm" onClick={() => setShowRegionDrawer(false)}></div>
                    <div className="relative w-80 max-w-[80%] bg-[#F0F0F0] text-gray-900 h-full shadow-2xl overflow-y-auto">
                        <div className="p-4 text-white flex justify-between items-center sticky top-0 font-bold uppercase tracking-wider text-sm shadow-md z-10" style={{ backgroundColor: siteSettings.primary_color }}>
                            <span>Menu</span>
                            <button onClick={() => setShowRegionDrawer(false)}>✕</button>
                        </div>
                        <div className="p-4 space-y-6">
                            <div className="md:hidden space-y-4">
                                <SearchBar primaryColor={siteSettings.primary_color} />

                                <div className="space-y-2">
                                    <label className="text-xs font-bold text-gray-500 uppercase">Select Date</label>
                                    <select
                                        value={selectedDate}
                                        onChange={(e) => setSelectedDate(e.target.value)}
                                        className="w-full bg-white text-gray-900 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2"
                                        style={{ '--tw-ring-color': siteSettings.primary_color } as React.CSSProperties}
                                    >
                                        {dates.map(date => <option key={date} value={date}>{date}</option>)}
                                        {!selectedDate && <option value="">Latest</option>}
                                    </select>
                                </div>

                                <div className="border-t border-gray-300 pt-4">
                                    {typeof window !== 'undefined' && localStorage.getItem('token') ? (
                                        <button
                                            onClick={() => {
                                                localStorage.removeItem('token');
                                                window.location.reload();
                                            }}
                                            className="text-red-600 font-bold text-sm w-full text-left"
                                        >
                                            Logout
                                        </button>
                                    ) : (
                                        <Link href="/login" className="text-blue-600 font-bold text-sm block">Login</Link>
                                    )}
                                </div>
                            </div>

                            <AdSlot zoneId="reader_sidebar" />
                            {regions.map((region) => (
                                <div key={region.id}>
                                    <h3 className="font-bold text-gray-800 mb-2 border-b border-gray-300 pb-1 uppercase text-sm">{region.name}</h3>
                                    <div className="space-y-1">
                                        {region.children?.map((child) => (
                                            <button
                                                key={child.id}
                                                onClick={() => { setSelectedRegion(child.slug); setShowRegionDrawer(false); }}
                                                className={`block w-full text-left px-3 py-1.5 rounded hover:bg-gray-200 text-sm uppercase ${selectedRegion === child.slug ? 'font-bold bg-blue-50' : 'text-gray-600'}`}
                                                style={{ color: selectedRegion === child.slug ? siteSettings.primary_color : undefined }}
                                            >
                                                » {child.name}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            )}

            {/* Content */}
            <div className="pt-16 flex-grow flex flex-col overflow-hidden relative group">
                {/* Top Ad */}
                <div className="w-full flex justify-center py-2 bg-gray-900/50 z-30">
                    {siteSettings.enable_ads !== false && <AdSlot zoneId="reader_top" />}
                </div>

                <div className="flex-grow flex items-center justify-center bg-gray-900 overflow-auto relative">
                    {!isReady ? (
                        <div className="text-white flex flex-col items-center gap-4">
                            {loading ? (
                                <>
                                    <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-white"></div>
                                    <p className="animate-pulse tracking-widest text-sm text-gray-400">LOADING PAPER...</p>
                                </>
                            ) : (
                                <div className="text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-16 h-16 mx-auto text-gray-600 mb-4">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                    <p className="text-xl font-bold text-gray-300">{error || "Edition Unavailable"}</p>
                                    <p className="text-gray-500 mt-2">Try selecting a different date or region.</p>
                                </div>
                            )}
                        </div>
                    ) : (
                        <>
                            <button onClick={() => flipbookRef.current?.prev()} className="absolute left-6 z-30 p-4 rounded-full bg-black/50 text-white hidden md:flex">←</button>
                            <div className="transition-transform duration-300 ease-out origin-center" style={{ transform: `scale(${zoomLevel})` }}>
                                <MyFlipbook
                                    ref={flipbookRef}
                                    pages={pages}
                                    onPageChange={handlePageChange}
                                    showClips={showClips}
                                    onClipClick={handleClipClick}
                                    isCropping={isCropping}
                                    onCropComplete={handleCropComplete}
                                    scale={zoomLevel}
                                />
                            </div>
                            <button onClick={() => flipbookRef.current?.next()} className="absolute right-6 z-30 p-4 rounded-full bg-black/50 text-white hidden md:flex">→</button>
                        </>
                    )}
                </div>

                {/* Bottom Ad */}
                <div className="w-full flex justify-center py-2 bg-gray-900/50 z-30 mb-14">
                    {siteSettings.enable_ads !== false && <AdSlot zoneId="reader_bottom" />}
                </div>
            </div>

            {/* Toolbar */}
            {/* Toolbar */}
            {/* Toolbar */}
            {isReady && (
                <div className="fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-black/80 backdrop-blur-md border border-gray-700 rounded-full px-3 py-2 md:px-4 md:py-3 flex items-center gap-2 md:gap-4 shadow-2xl z-50 transition-all duration-200 max-w-[98vw] overflow-x-auto no-scrollbar">

                    {/* Controls Group */}
                    <div className="flex items-center gap-1 md:gap-3 flex-shrink-0">
                        {/* Show/Hide Clips Toggle */}
                        <button
                            onClick={() => setShowClips(!showClips)}
                            className={`p-2 rounded-full transition-all ${showClips ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-400 hover:text-white hover:bg-gray-700'}`}
                            title={showClips ? "Hide Clips" : "Show Clips"}
                        >
                            {/* Paperclip Icon */}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" />
                            </svg>
                        </button>

                        {/* Free Crop Button */}
                        <button
                            onClick={() => setIsCropping(!isCropping)}
                            className={`p-2 rounded-full transition-all ${isCropping ? 'bg-green-600 text-white shadow-lg shadow-green-500/30' : 'text-gray-400 hover:text-white hover:bg-gray-700'}`}
                            title="Free Crop"
                        >
                            {/* Scissors Icon */}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M7.875 14.25l1.214 1.942a2.25 2.25 0 001.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 011.872 1.002l.164.246a2.25 2.25 0 001.872 1.002h2.005a2.25 2.25 0 001.872-1.002l.164-.246A2.25 2.25 0 0121.59 9h.003" />
                            </svg>
                        </button>
                    </div>

                    <div className="h-6 w-px bg-gray-600 flex-shrink-0"></div>

                    {/* Pagination */}
                    <div className="flex items-center gap-1 md:gap-3 text-xs md:text-sm font-mono text-gray-300 flex-shrink-0">
                        <button onClick={() => flipbookRef.current?.prev()} className="hover:text-white transition-colors p-1">←</button>
                        <span className="min-w-[3ch] text-center">{currentPageIndex + 1} / {pages.length}</span>
                        <button onClick={() => flipbookRef.current?.next()} className="hover:text-white transition-colors p-1">→</button>
                    </div>

                    <div className="h-6 w-px bg-gray-600 flex-shrink-0"></div>

                    {/* Zoom */}
                    <div className="flex items-center gap-0 md:gap-1 flex-shrink-0">
                        <button onClick={() => handleZoom(-0.1)} className="p-1 text-gray-400 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-4 h-4">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 12h-15" />
                            </svg>
                        </button>
                        <span className="text-xs text-gray-400 w-8 text-center">{Math.round(zoomLevel * 100)}%</span>
                        <button onClick={() => handleZoom(0.1)} className="p-1 text-gray-400 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-4 h-4">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </button>
                    </div>

                    <button onClick={() => setShowGrid(true)} className="ml-0 p-2 text-gray-400 hover:text-white hover:bg-gray-700 rounded-full transition-colors flex-shrink-0" title="View Grid">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-5 h-5">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                    </button>
                </div>
            )}

            {/* Modals */}
            {showGrid && isReady && (
                <div className="fixed inset-0 z-50 bg-black/95 backdrop-blur-md overflow-y-auto animate-in fade-in">
                    <div className="sticky top-0 bg-black/90 p-4 flex justify-between items-center border-b border-gray-800 z-10">
                        <h2 className="text-white text-xl font-bold">All Pages</h2>
                        <button onClick={() => setShowGrid(false)} className="text-white p-2">✕</button>
                    </div>
                    <div className="p-8 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">
                        {pages.map((page, index) => (
                            <button key={page.id} onClick={() => { flipbookRef.current?.goToPage(index); setCurrentPageIndex(index); setShowGrid(false); }} className="relative aspect-[0.7] rounded-lg overflow-hidden border-2 border-gray-800 hover:border-white">
                                <img src={page.url} alt={`Page ${page.page_number}`} className="w-full h-full object-cover" loading="lazy" />
                            </button>
                        ))}
                    </div>
                </div>
            )}



            {isSubscribing && <SubscriptionModal onClose={() => setIsSubscribing(false)} />}

            {activeClipperPage && (
                <ClipperModal
                    imageUrl={activeClipperPage.url}
                    pageId={activeClipperPage.id}
                    onClose={() => setActiveClipperPage(null)}
                    onClipSuccess={(url) => { console.log("Clip created:", url); }}
                    initialClipData={clipperInitialData}
                />
            )}

            {shareClipUrl && (
                <ShareClipModal
                    clipUrl={shareClipUrl}
                    onClose={() => setShareClipUrl(null)}
                />
            )}
        </main>
    );
}

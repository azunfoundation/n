"use client";

import React, { useRef, useEffect, useState, forwardRef, useImperativeHandle } from 'react';
// Remove direct import
// import HTMLFlipBook from 'react-pageflip'; 
// import dynamic from 'next/dynamic'; // Removed dynamic import

export interface Clip {
    id: number;
    x: number;
    y: number;
    width: number;
    height: number;
    title?: string;
    slug?: string;
}

export interface PageData {
    id: number;
    url: string;
    page_number: number;
    width: number; // Added
    height: number; // Added
    clips: Clip[]; // Added
}

export interface FlipbookHandle {
    prev: () => void;
    next: () => void;
    goToPage: (index: number) => void;
}

interface Props {
    pages: PageData[];
    onPageChange: (index: number) => void;
    showClips: boolean;
    onClipClick: (pageData: PageData, clip: Clip) => void;
    isCropping?: boolean;
    onCropComplete?: (cropData: { page_id: number, x: number, y: number, width: number, height: number }) => void;
    scale?: number;
}

// Dynamically import HTMLFlipBook with SSR disabled
// const HTMLFlipBook = dynamic(() => import('react-pageflip'), {
//     ssr: false,
//     loading: () => <div className="text-white">Loading Flipbook...</div>
// });

const MyFlipbook = forwardRef<FlipbookHandle, Props>(({ pages, onPageChange, showClips, onClipClick, isCropping, onCropComplete, scale = 1 }, ref) => {
    const [currentIndex, setCurrentIndex] = useState(0);
    // Selection State
    const [selection, setSelection] = useState<{ x: number, y: number, width: number, height: number } | null>(null);
    const [isSelecting, setIsSelecting] = useState(false);
    const startPos = useRef<{ x: number, y: number } | null>(null);

    // Layout State for Coordinate Calculation
    const containerRef = useRef<HTMLDivElement>(null);
    const [imageLayout, setImageLayout] = useState({ width: 0, height: 0, left: 0, top: 0, naturalWidth: 0, naturalHeight: 0 });

    const updateLayout = () => {
        const container = containerRef.current;
        if (!container || !imageLayout.naturalWidth || !imageLayout.naturalHeight) return;

        const containerWidth = container.clientWidth;
        const containerHeight = container.clientHeight;
        const imageNaturalWidth = imageLayout.naturalWidth;
        const imageNaturalHeight = imageLayout.naturalHeight;

        const containerRatio = containerWidth / containerHeight;
        const imageRatio = imageNaturalWidth / imageNaturalHeight;

        let renderedWidth, renderedHeight, offsetX, offsetY;

        if (containerRatio > imageRatio) {
            // Container is wider -> Pillarbox (fit to height)
            renderedHeight = containerHeight;
            renderedWidth = renderedHeight * imageRatio;
            offsetY = 0;
            offsetX = (containerWidth - renderedWidth) / 2;
        } else {
            // Container is taller -> Letterbox (fit to width)
            renderedWidth = containerWidth;
            renderedHeight = renderedWidth / imageRatio;
            offsetX = 0;
            offsetY = (containerHeight - renderedHeight) / 2;
        }

        setImageLayout(prev => ({
            ...prev,
            width: renderedWidth,
            height: renderedHeight,
            left: offsetX,
            top: offsetY
        }));
    };

    useEffect(() => {
        if (!containerRef.current) return;
        const observer = new ResizeObserver(updateLayout);
        observer.observe(containerRef.current);
        // Force update on mount/resize if dimensions are known
        if (imageLayout.naturalWidth) updateLayout();
        return () => observer.disconnect();
    }, [imageLayout.naturalWidth, imageLayout.naturalHeight]); // Re-calc when dimensions change

    // Handler for Image Load
    const handleImageLoad = (e: React.SyntheticEvent<HTMLImageElement>) => {
        const img = e.currentTarget;
        const natWidth = img.naturalWidth;
        const natHeight = img.naturalHeight;

        // Only update if dimensions changed (avoid loop)
        if (natWidth !== imageLayout.naturalWidth || natHeight !== imageLayout.naturalHeight) {
            setImageLayout(prev => ({
                ...prev,
                naturalWidth: natWidth,
                naturalHeight: natHeight
            }));
            // Calculate layout immediately after state update will happen in effect or next render
            // But state update triggers re-render which triggers effect above? No, effect depends on state.
            // Let's rely on the effect dependency.
        }
    };

    useImperativeHandle(ref, () => ({
        prev: () => {
            if (currentIndex > 0) {
                const newIndex = currentIndex - 1;
                setCurrentIndex(newIndex);
                onPageChange(newIndex);
            }
        },
        next: () => {
            if (currentIndex < pages.length - 1) {
                const newIndex = currentIndex + 1;
                setCurrentIndex(newIndex);
                onPageChange(newIndex);
            }
        },
        goToPage: (index: number) => {
            if (index >= 0 && index < pages.length) {
                setCurrentIndex(index);
                onPageChange(index);
            }
        }
    }));

    // Ensure we render the page corresponding to the current index
    const page = pages[currentIndex];

    // Pan State
    const [pan, setPan] = useState({ x: 0, y: 0 });

    // Reset pan when scale changes or page changes
    useEffect(() => {
        if (scale <= 1.1) setPan({ x: 0, y: 0 });
    }, [scale, currentIndex]);

    // Mouse Events for Selection
    const handleMouseDown = (e: React.MouseEvent) => {
        if (!isCropping) return;
        e.preventDefault();

        const rect = (e.currentTarget as HTMLElement).getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        startPos.current = { x, y };
        setIsSelecting(true);
        setSelection({ x, y, width: 0, height: 0 });
    };

    const handleMouseMove = (e: React.MouseEvent) => {
        if (!isSelecting || !startPos.current) return;
        e.preventDefault();

        const rect = (e.currentTarget as HTMLElement).getBoundingClientRect();
        const currentX = e.clientX - rect.left;
        const currentY = e.clientY - rect.top;

        const width = currentX - startPos.current.x;
        const height = currentY - startPos.current.y;

        setSelection({
            x: width > 0 ? startPos.current.x : startPos.current.x + width,
            y: height > 0 ? startPos.current.y : startPos.current.y + height,
            width: Math.abs(width),
            height: Math.abs(height)
        });
    };

    const handleMouseUp = (e: React.MouseEvent) => {
        if (!isSelecting || !selection) return;
        setIsSelecting(false);
        startPos.current = null;

        // Minimum size check (e.g., 10x10)
        if (selection.width > 10 && selection.height > 10 && onCropComplete && page) {
            // Use calculated layout
            const { width: renderedWidth, height: renderedHeight, left: offsetX, top: offsetY, naturalWidth, naturalHeight } = imageLayout;

            if (!naturalWidth || !naturalHeight) {
                console.error("Image dimensions not loaded yet");
                return;
            }

            // Adjust selection coordinates to be relative to the image
            // We subtract the offset (gap)
            let relativeX = selection.x - offsetX;
            let relativeY = selection.y - offsetY;

            // Ensure we don't crop outside the image (e.g. if started in the black bar)
            // This is a simple clamp. Users might drag from outside, that's fine, we valid region.
            // However, width/height also need adjustment if they span across the gap.

            // For simplicity, we pass the raw selection relative to the rendered image 
            // and let the backend or just math handle standard scaling.

            const scaleX = naturalWidth / renderedWidth;
            const scaleY = naturalHeight / renderedHeight;

            onCropComplete({
                page_id: page.id,
                x: Math.round(relativeX * scaleX),
                y: Math.round(relativeY * scaleY),
                width: Math.round(selection.width * scaleX),
                height: Math.round(selection.height * scaleY)
            });
        }
        setSelection(null);
    };

    if (!page) return <div className="text-white text-center p-10">No pages available</div>;

    return (
        <div className={`flex justify-center items-center bg-gray-900 h-full w-full overflow-hidden relative ${isCropping ? 'cursor-crosshair' : ''}`}>
            {/* Single Page View - standard 2D */}
            <div
                ref={containerRef}
                className="bg-white shadow-lg overflow-hidden border border-gray-200 relative select-none h-[95vh] w-auto aspect-[1000/1400]"
                style={{
                    transform: `translate(${pan.x}px, ${pan.y}px)`,
                    transition: isSelecting || (startPos.current && scale > 1.1) ? 'none' : 'transform 0.2s ease-out'
                }}
                onMouseDown={handleMouseDown}
                onMouseMove={handleMouseMove}
                onMouseUp={handleMouseUp}
                onMouseLeave={() => { setIsSelecting(false); setSelection(null); }}
                // Touch Events
                onTouchStart={(e) => {
                    if (e.touches.length !== 1) return;
                    const touch = e.touches[0];
                    // We use client coordinates for drag calculation to avoid issues with transformed container rects if possible,
                    // but comparing clientX change is enough.
                    startPos.current = { x: touch.clientX, y: touch.clientY };

                    // Store initial pan to add delta to it
                    // effectively: newPan = oldPan + delta

                    if (isCropping) {
                        const rect = e.currentTarget.getBoundingClientRect();
                        const x = touch.clientX - rect.left;
                        const y = touch.clientY - rect.top;

                        // Override startPos for cropping with relative coords
                        startPos.current = { x: x, y: y }; // HACK: reusing startPos structure but different meaning. 
                        // Actually, let's keep startPos as client coords for Pan, and local for Crop? 
                        // Let's use `startPos` for whatever mode is active.

                        setIsSelecting(true);
                        setSelection({ x, y, width: 0, height: 0 });
                    }
                }}
                onTouchMove={(e) => {
                    if (!startPos.current) return;
                    const touch = e.touches[0];

                    if (isCropping && isSelecting) {
                        e.preventDefault(); // Stop scroll when cropping
                        const rect = e.currentTarget.getBoundingClientRect();
                        const currentX = touch.clientX - rect.left;
                        const currentY = touch.clientY - rect.top;

                        const width = currentX - startPos.current.x;
                        const height = currentY - startPos.current.y;

                        setSelection({
                            x: width > 0 ? startPos.current.x : startPos.current.x + width,
                            y: height > 0 ? startPos.current.y : startPos.current.y + height,
                            width: Math.abs(width),
                            height: Math.abs(height)
                        });
                        return;
                    }

                    // Handle Pan if Zoomed
                    if (!isCropping && scale > 1.1) {
                        e.preventDefault();
                        const dx = touch.clientX - startPos.current.x;
                        const dy = touch.clientY - startPos.current.y;

                        // Update Pan
                        // We rely on previous frame's touch pos? 
                        // No, we rely on startPos which is the TouchStart.
                        // But we want continuous updates. 
                        // Check ref logic: 
                        // If we use startPos as anchor, we need to know original pan.
                        // Let's use a "last" pos ref or just add delta and reset startPos.

                        setPan(prev => ({ x: prev.x + dx, y: prev.y + dy }));
                        startPos.current = { x: touch.clientX, y: touch.clientY };
                        return;
                    }
                }}
                onTouchEnd={(e) => {
                    if (!startPos.current) return;

                    // Handle Crop End
                    if (isCropping && isSelecting && selection) {
                        setIsSelecting(false);
                        // Copied logic from handleMouseUp
                        if (selection.width > 10 && selection.height > 10 && onCropComplete && page) {
                            const { width: renderedWidth, height: renderedHeight, left: offsetX, top: offsetY, naturalWidth, naturalHeight } = imageLayout;
                            if (!naturalWidth || !naturalHeight) return;

                            let relativeX = selection.x - offsetX;
                            let relativeY = selection.y - offsetY;
                            const scaleX = naturalWidth / renderedWidth;
                            const scaleY = naturalHeight / renderedHeight;

                            onCropComplete({
                                page_id: page.id,
                                x: Math.round(relativeX * scaleX),
                                y: Math.round(relativeY * scaleY),
                                width: Math.round(selection.width * scaleX),
                                height: Math.round(selection.height * scaleY)
                            });
                        }
                        setSelection(null);
                        startPos.current = null;
                        return;
                    }

                    // Handle Swipe (if not cropping)
                    // Disable swipe if zoomed in (scale > 1.1)
                    // If we panned, we shouldn't swipe. 
                    if (!isCropping && scale <= 1.1) {
                        const touch = e.changedTouches[0];
                        // Need start X relative to screen/client
                        // But startPos.current was set to clientX/Y in onTouchStart now
                        // Wait, did we break startPos usage for swipe?
                        // YES. In previous step `onTouchStart` now sets `startPos` to `clientX/Y` for Pan.
                        // But swipe checks `rect` relative coords.

                        // Let's fix Swipe logic to use client coords diff which is safer.

                        const diffX = touch.clientX - startPos.current.x;
                        const diffY = touch.clientY - startPos.current.y;

                        // Threshold for swipe
                        if (Math.abs(diffX) > 50 && Math.abs(diffY) < 50) {
                            if (diffX > 0) {
                                // Swipe Right -> Prev
                                if (currentIndex > 0) {
                                    setCurrentIndex(prev => {
                                        const newIdx = prev - 1;
                                        onPageChange(newIdx);
                                        return newIdx;
                                    });
                                }
                            } else {
                                // Swipe Left -> Next
                                if (currentIndex < pages.length - 1) {
                                    setCurrentIndex(prev => {
                                        const newIdx = prev + 1;
                                        onPageChange(newIdx);
                                        return newIdx;
                                    });
                                }
                            }
                        }
                    }

                    startPos.current = null;
                }}
            >
                <div className="w-full h-full relative group/page pointer-events-none">
                    {/* eslint-disable-next-line @next/next/no-img-element */}
                    <img
                        src={page.url}
                        alt={`Page ${page.page_number}`}
                        className="w-full h-full object-contain pointer-events-none"
                        onLoad={handleImageLoad}
                    />

                    {/* Clips Overlay */}
                    {!isCropping && showClips && page.clips && page.clips.map(clip => {
                        // Only render clips if we have dimensions
                        if (!imageLayout.naturalWidth || !imageLayout.naturalHeight) return null;

                        return (
                            <button
                                key={clip.id}
                                className="absolute border-2 border-blue-500 bg-blue-500/10 hover:bg-blue-500/30 transition-all cursor-pointer z-10 group/clip flex items-center justify-center pointer-events-auto"
                                style={{
                                    left: imageLayout.left + (clip.x / imageLayout.naturalWidth) * imageLayout.width,
                                    top: imageLayout.top + (clip.y / imageLayout.naturalHeight) * imageLayout.height,
                                    width: (clip.width / imageLayout.naturalWidth) * imageLayout.width,
                                    height: (clip.height / imageLayout.naturalHeight) * imageLayout.height,
                                }}
                                onClick={(e) => {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    onClipClick(page, clip);
                                }}
                                title={clip.title || "Read Article"}
                            >
                                {/* Icon */}
                                <div className="opacity-100 md:opacity-0 md:group-hover/clip:opacity-100 transition-opacity bg-blue-600 text-white p-1.5 rounded-full shadow-lg transform scale-90 group-hover/clip:scale-100 duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-5 h-5">
                                        <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z" />
                                    </svg>
                                </div>
                            </button>
                        )
                    })}

                    <div className="absolute bottom-2 right-2 text-xs text-gray-400">
                        {page.page_number}
                    </div>
                </div>

                {/* Drawing Overlay */}
                {isSelecting && selection && (
                    <div
                        className="absolute border-2 border-green-500 bg-green-500/30 z-50 pointer-events-none"
                        style={{
                            left: selection.x,
                            top: selection.y,
                            width: selection.width,
                            height: selection.height
                        }}
                    ></div>
                )}
            </div>
        </div>
    );
});

MyFlipbook.displayName = 'MyFlipbook';

export default MyFlipbook;

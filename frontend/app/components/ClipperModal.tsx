"use client";

import React, { useState, useRef } from "react";
import Cropper, { ReactCropperElement } from "react-cropper";
import "cropperjs/dist/cropper.css";

interface Props {
    imageUrl: string;
    pageId: number;
    onClose: () => void;
    onClipSuccess: (url: string) => void;
    initialClipData?: { url: string, id: number, isArticle?: boolean } | null;
}

export default function ClipperModal({ imageUrl, pageId, onClose, onClipSuccess, initialClipData }: Props) {
    const cropperRef = useRef<ReactCropperElement>(null);
    const [loading, setLoading] = useState(false);
    const [clipData, setClipData] = useState<{ url: string, id: number, isArticle?: boolean } | null>(initialClipData || null);

    const handleCrop = async () => {
        const cropper = cropperRef.current?.cropper;
        if (!cropper) return;

        setLoading(true);

        // Get Data from Cropper
        const data = cropper.getData(true);

        try {
            const response = await fetch("http://localhost:8000/api/clips/crop", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    page_id: pageId,
                    x: data.x,
                    y: data.y,
                    width: data.width,
                    height: data.height
                }),
            });

            if (!response.ok) throw new Error("Clip failed");

            const result = await response.json();
            // result.public_url is the public link to the clip image/page
            // Backend currently returns { success: true, public_url: ..., clip_id: ... }
            setClipData({ url: result.public_url, id: result.clip_id });

        } catch (e) {
            alert("Error creating clip");
            console.error(e);
        } finally {
            setLoading(false);
        }
    };

    if (clipData) {
        return (
            <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/95 backdrop-blur-sm animate-in fade-in">
                <div className="bg-white p-6 w-full max-w-md relative flex flex-col rounded-xl shadow-2xl">
                    <div className="text-center">
                        <div className="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                            <svg className="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 className="text-lg font-medium text-gray-900">Clip Ready to Share!</h3>
                        <p className="text-sm text-gray-500 mt-2">Your news clip has been created successfully.</p>

                        <div className="mt-6 flex flex-col gap-3">
                            <a
                                href={`https://wa.me/?text=${encodeURIComponent("Check out this news clip: " + clipData.url)}`}
                                target="_blank"
                                className="flex items-center justify-center gap-2 w-full py-2 bg-[#25D366] text-white rounded-lg font-bold hover:opacity-90 transition-opacity"
                            >
                                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" /></svg>
                                Share on WhatsApp
                            </a>
                            <a
                                href={`https://twitter.com/intent/tweet?text=${encodeURIComponent("News Clip")}&url=${encodeURIComponent(clipData.url)}`}
                                target="_blank"
                                className="flex items-center justify-center gap-2 w-full py-2 bg-black text-white rounded-lg font-bold hover:bg-gray-800 transition-colors"
                            >
                                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" /></svg>
                                X (Twitter)
                            </a>
                            <a
                                href={`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(clipData.url)}`}
                                target="_blank"
                                className="flex items-center justify-center gap-2 w-full py-2 bg-[#1877F2] text-white rounded-lg font-bold hover:bg-blue-700 transition-colors"
                            >
                                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036c-2.148 0-2.797 1.603-2.797 4.16v1.97h4.152l-.585 3.667h-3.567v7.98h-5.021Z" /></svg>
                                Facebook
                            </a>

                            <button
                                onClick={() => {
                                    navigator.clipboard.writeText(clipData.url);
                                    alert('Link Copied!');
                                }}
                                className="mt-2 text-sm text-gray-500 hover:text-gray-900 border border-gray-200 py-2 rounded"
                            >
                                Copy Link
                            </button>

                            {!clipData.isArticle && (
                                <a
                                    href={`http://localhost:8000/api/clip/${clipData.id}/download`}
                                    target="_blank"
                                    download
                                    className="mt-2 flex items-center justify-center gap-2 w-full py-2 bg-gray-600 text-white rounded-lg font-bold hover:bg-gray-700 transition-colors"
                                >
                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    Download Image
                                </a>
                            )}
                        </div>
                    </div>
                    <button onClick={onClose} className="mt-6 text-center text-sm text-gray-400 hover:text-gray-600">Close</button>
                </div>
            </div>
        );
    }

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-90 animate-in fade-in">
            <div className="bg-white p-4 w-full h-full md:w-3/4 md:h-3/4 relative flex flex-col rounded-lg">
                <div className="flex justify-between items-center mb-2">
                    <h3 className="font-bold text-black">Clip News</h3>
                    <button onClick={onClose} className="text-red-500 font-bold px-2 py-1">X</button>
                </div>

                <div className="flex-1 relative overflow-hidden bg-gray-200">
                    <Cropper
                        src={imageUrl}
                        style={{ height: "100%", width: "100%" }}
                        initialAspectRatio={NaN}
                        guides={true}
                        ref={cropperRef}
                        viewMode={1}
                        // autoCropArea={1}
                        background={false}
                    />
                </div>

                <div className="mt-4 flex justify-end gap-2">
                    <button onClick={onClose} className="px-4 py-2 bg-gray-500 text-white rounded">
                        Cancel
                    </button>
                    <button
                        onClick={handleCrop}
                        disabled={loading}
                        className="px-6 py-2 bg-blue-600 text-white rounded font-bold"
                    >
                        {loading ? "Clipping..." : "✂️ Create Clip"}
                    </button>
                </div>
            </div>
        </div>
    );
}

"use client";

import React, { useState, useRef } from "react";
import Cropper, { ReactCropperElement } from "react-cropper";
import "cropperjs/dist/cropper.css";

interface Props {
    imageUrl: string;
    pageId: number;
    onClose: () => void;
}

export default function FreeCropModal({ imageUrl, pageId, onClose }: Props) {
    const cropperRef = useRef<ReactCropperElement>(null);
    const [loading, setLoading] = useState(false);
    const [clipData, setClipData] = useState<{ url: string } | null>(null);

    const handleCrop = async () => {
        const cropper = cropperRef.current?.cropper;
        if (!cropper) return;

        setLoading(true);

        // Get Data from Cropper
        const data = cropper.getData(true);

        try {
            const response = await fetch("http://localhost:8000/api/free-crop", {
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
            // result.public_url is the public link to the image
            setClipData({ url: result.public_url });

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
                        <h3 className="text-lg font-medium text-gray-900">Crop Ready to Share!</h3>
                        <p className="text-sm text-gray-500 mt-2">Your selected area is ready.</p>

                        <div className="mt-6 flex flex-col gap-3">
                            <a
                                href={`https://wa.me/?text=${encodeURIComponent("Check out this news clip: " + clipData.url)}`}
                                target="_blank"
                                className="flex items-center justify-center gap-2 w-full py-2 bg-[#25D366] text-white rounded-lg font-bold hover:opacity-90 transition-opacity"
                            >
                                WhatsApp
                            </a>
                            <a
                                href={`https://twitter.com/intent/tweet?text=${encodeURIComponent("News Clip")}&url=${encodeURIComponent(clipData.url)}`}
                                target="_blank"
                                className="flex items-center justify-center gap-2 w-full py-2 bg-black text-white rounded-lg font-bold hover:bg-gray-800 transition-colors"
                            >
                                X (Twitter)
                            </a>
                            <a
                                href={`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(clipData.url)}`}
                                target="_blank"
                                className="flex items-center justify-center gap-2 w-full py-2 bg-[#1877F2] text-white rounded-lg font-bold hover:bg-blue-700 transition-colors"
                            >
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

                            <a
                                href={clipData.url}
                                target="_blank"
                                download
                                className="mt-2 flex items-center justify-center gap-2 w-full py-2 bg-gray-600 text-white rounded-lg font-bold hover:bg-gray-700 transition-colors"
                            >
                                Download Image
                            </a>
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
                    <h3 className="font-bold text-black">Free Crop Tool</h3>
                    <button onClick={onClose} className="text-red-500 font-bold px-2 py-1">X</button>
                </div>

                <div className="bg-blue-50 p-2 mb-2 text-sm text-blue-800 rounded">
                    Select the area you want to crop and share.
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
                        {loading ? "Processing..." : "✂️ Crop & Share"}
                    </button>
                </div>
            </div>
        </div>
    );
}

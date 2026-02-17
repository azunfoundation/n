"use client";

import React, { useState } from "react";

interface Props {
    clipUrl: string;
    onClose: () => void;
}

export default function ShareClipModal({ clipUrl, onClose }: Props) {
    const handleCopy = () => {
        navigator.clipboard.writeText(clipUrl);
        alert('Link Copied!');
    };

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
                    <p className="text-sm text-gray-500 mt-2">Your selection has been cropped successfully.</p>

                    <div className="mt-6 flex flex-col gap-3">
                        <a
                            href={`https://wa.me/?text=${encodeURIComponent("Check out this news clip: " + clipUrl)}`}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="flex items-center justify-center gap-2 w-full py-2 bg-[#25D366] text-white rounded-lg font-bold hover:opacity-90 transition-opacity"
                        >
                            WhatsApp
                        </a>
                        <a
                            href={`https://twitter.com/intent/tweet?text=${encodeURIComponent("News Clip")}&url=${encodeURIComponent(clipUrl)}`}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="flex items-center justify-center gap-2 w-full py-2 bg-black text-white rounded-lg font-bold hover:bg-gray-800 transition-colors"
                        >
                            X (Twitter)
                        </a>
                        <a
                            href={`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(clipUrl)}`}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="flex items-center justify-center gap-2 w-full py-2 bg-[#1877F2] text-white rounded-lg font-bold hover:bg-blue-700 transition-colors"
                        >
                            Facebook
                        </a>

                        <button
                            onClick={handleCopy}
                            className="mt-2 text-sm text-gray-500 hover:text-gray-900 border border-gray-200 py-2 rounded"
                        >
                            Copy Link
                        </button>

                        <a
                            href={clipUrl}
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

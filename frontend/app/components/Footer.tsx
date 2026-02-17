import Link from "next/link";

interface SiteSettings {
    site_name: string;
    primary_color: string;
    enable_static_pages?: boolean;
}

interface FooterProps {
    siteSettings: SiteSettings;
}

export default function Footer({ siteSettings }: FooterProps) {
    const primaryColor = siteSettings.primary_color;

    return (
        <footer className="bg-white dark:bg-zinc-900 border-t border-gray-200 dark:border-zinc-800 py-12 mt-auto">
            <div className="max-w-7xl mx-auto px-4 text-center">
                <div className="flex items-center justify-center gap-2 mb-4">
                    <div className="h-6 w-6 rounded flex items-center justify-center text-white font-bold text-xs" style={{ backgroundColor: primaryColor }}>
                        {siteSettings.site_name.charAt(0)}
                    </div>
                    <span className="font-bold text-lg text-gray-900 dark:text-white">{siteSettings.site_name}</span>
                </div>
                <div className="flex justify-center gap-6 mb-8 text-sm text-gray-500 dark:text-gray-400">
                    {siteSettings.enable_static_pages !== false && (
                        <>
                            <Link href="/about" className="hover:text-gray-900 dark:hover:text-white transition-colors">About Us</Link>
                            <Link href="/contact" className="hover:text-gray-900 dark:hover:text-white transition-colors">Contact</Link>
                            <Link href="/privacy-policy" className="hover:text-gray-900 dark:hover:text-white transition-colors">Privacy Policy</Link>
                        </>
                    )}
                </div>
                <p className="text-gray-400 text-sm">© {new Date().getFullYear()} {siteSettings.site_name}. All rights reserved.</p>
            </div>
        </footer>
    );
}

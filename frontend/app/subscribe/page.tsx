"use client";

import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";

interface Plan {
    id: number;
    name: string;
    description: string;
    price: number;
    duration_days: number;
}

export default function SubscribePage() {
    const [plans, setPlans] = useState<Plan[]>([]);
    const [loading, setLoading] = useState(true);
    const router = useRouter();

    useEffect(() => {
        // Load razorpay script
        const script = document.createElement("script");
        script.src = "https://checkout.razorpay.com/v1/checkout.js";
        script.async = true;
        document.body.appendChild(script);

        fetch("http://localhost:8000/api/plans")
            .then((res) => res.json())
            .then((data) => {
                setPlans(data);
                setLoading(false);
            })
            .catch((err) => {
                console.error("Failed to fetch plans", err);
                setLoading(false);
            });
    }, []);

    const handleSubscribe = async (plan: Plan) => {
        const token = localStorage.getItem("token");
        if (!token) {
            alert("Please login to subscribe");
            router.push("/login"); // Assuming login page exists, or handle auth
            return;
        }

        try {
            // 1. Initiate Order
            const res = await fetch("http://localhost:8000/api/subscribe/initiate", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Authorization": `Bearer ${token}`
                },
                body: JSON.stringify({ plan_id: plan.id }),
            });

            const order = await res.json();

            if (!res.ok) {
                alert("Failed to initiate order");
                return;
            }

            // 2. Open Razorpay
            const options = {
                key: order.key,
                amount: order.amount,
                currency: "INR",
                name: order.name,
                description: order.description,
                order_id: order.order_id,
                prefill: order.prefill,
                theme: { color: "#3399cc" },
                handler: async function (response: any) {
                    // 3. Verify Payment
                    const verifyRes = await fetch("http://localhost:8000/api/subscribe/verify", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Authorization": `Bearer ${token}`
                        },
                        body: JSON.stringify({
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature
                        }),
                    });

                    if (verifyRes.ok) {
                        alert("Subscription Successful!");
                        router.push("/read");
                    } else {
                        alert("Payment Verification Failed");
                    }
                },
            };

            const rzp1 = new (window as any).Razorpay(options);
            rzp1.open();

        } catch (err: any) {
            console.error("Subscribe Error:", err);
            alert(err.message || "Something went wrong");
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
            <div className="max-w-7xl mx-auto">
                <div className="text-center">
                    <h2 className="text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">
                        Simple, transparent pricing
                    </h2>
                    <p className="mt-4 text-xl text-gray-600 dark:text-gray-300">
                        Choose the plan that fits your needs.
                    </p>
                </div>

                {loading ? (
                    <div className="mt-12 text-center text-gray-500">Loading plans...</div>
                ) : (
                    <div className="mt-12 space-y-4 sm:mt-16 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-6 lg:max-w-4xl lg:mx-auto xl:max-w-none xl:mx-0 xl:grid-cols-3">
                        {plans.map((plan) => (
                            <div key={plan.id} className="border border-gray-200 rounded-lg shadow-sm divide-y divide-gray-200 bg-white dark:bg-gray-800 dark:border-gray-700">
                                <div className="p-6">
                                    <h3 className="text-lg leading-6 font-medium text-gray-900 dark:text-white">{plan.name}</h3>
                                    <p className="mt-4 text-sm text-gray-500 dark:text-gray-300">{plan.description}</p>
                                    <p className="mt-8">
                                        <span className="text-4xl font-extrabold text-gray-900 dark:text-white">₹{plan.price}</span>
                                        <span className="text-base font-medium text-gray-500 dark:text-gray-400">/{plan.duration_days} days</span>
                                    </p>
                                    <button
                                        onClick={() => handleSubscribe(plan)}
                                        className="mt-8 block w-full bg-blue-600 border border-transparent rounded-md py-2 text-sm font-semibold text-white text-center hover:bg-blue-700"
                                    >
                                        Subscribe Now
                                    </button>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}

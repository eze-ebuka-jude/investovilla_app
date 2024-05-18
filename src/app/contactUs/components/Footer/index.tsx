"use client";

import { motion } from "framer-motion";
/* eslint-disable @next/next/no-img-element */
import React from "react";
import { useState, useEffect } from "react";

import {
	TiSocialFacebook,
	TiSocialInstagram,
	TiSocialLinkedin,
	TiSocialYoutube,
} from "react-icons/ti";

export default function Footer() {
	const [isAscended, setIsAscended] = useState(false);

	useEffect(() => {
		setIsAscended((prev) => !prev);
		const interval = setInterval(() => {
			setIsAscended((prev) => !prev);
		}, 2000); // Adjust the interval duration as needed (2000 milliseconds = 2 seconds)

		return () => clearInterval(interval);
	}, []);

	const variants = {
		ascended: { y: 50, transition: { ease: "easeInOut", duration: 3 } },
		initial: { y: 0, transition: { ease: "easeInOut", duration: 3 } },
	};

	return (
		<footer
			className="bg-[color:var(--greenish-blue)] text-white"
			style={{
				paddingTop: "clamp(40px, 6vw, 130px)",
			}}
		>
			<section className="container mx-auto w-full">
				{/* <section className="flex items-center justify-center sm:flex-row flex-col">
					<img src="/logo.png" alt="" className="h-[100px]" />
					<span className="border-[color:var(--grayish-blue)] border-r-0 border mx-[50px] h-[56px] sm:flex hidden" />
					<ul className="social-profile list-style flex items-center sm:mt-0 mt-8">
						<li className="w-[32px] h-[32px] rounded-full border-[color:var(--grayish-blue)] border flex items-center justify-center mr-3">
							<a className="facebook" target="_blank" href="#">
								<TiSocialFacebook className="text-white text-lg" />
							</a>
						</li>
						<li className="w-[32px] h-[32px] rounded-full border-[color:var(--grayish-blue)] border flex items-center justify-center mr-3">
							<a className="facebook" target="_blank" href="#">
								<TiSocialLinkedin className="text-white text-2xl" />
							</a>
						</li>
						<li className="w-[32px] h-[32px] rounded-full border-[color:var(--grayish-blue)] border flex items-center justify-center mr-3">
							<a className="facebook" target="_blank" href="#">
								<TiSocialInstagram className="text-white text-lg" />
							</a>
						</li>
						<li className="w-[32px] h-[32px] rounded-full border-[color:var(--grayish-blue)] border flex items-center justify-center mr-3">
							<a className="facebook" target="_blank" href="#">
								<TiSocialYoutube className="text-white text-lg" />
							</a>
						</li>
					</ul>
				</section>
				<hr className="border-[color:var(--grayish-blue)] my-8" /> */}
				<section className="grid sm:grid-cols-2 mx-auto w-full px-5 gap-[40px] max-w-[500px]">
					<section className="flex flex-col text-xs">
						{/* <h4
							className="font-[600] mb-[29px] text-[22px]"
							style={{
								fontSize: "clamp(18px, 4vw, 22px)",
							}}
						>
							About
						</h4> */}
						<ul
							className="grid gap-3"
							style={{
								fontSize: "clamp(14px, 4vw, 18px)",
							}}
						>
							<li>About</li>
							<li>Incubation</li>
							<li>Partner/Invest</li>
						</ul>
					</section>
					<section className="flex flex-col">
						{/* <h4
							className="font-[600] mb-[29px] text-[22px]"
							style={{
								fontSize: "clamp(18px, 4vw, 22px)",
							}}
						>
							Our Services
						</h4> */}
						<ul
							className="grid gap-3"
							style={{
								fontSize: "clamp(14px, 4vw, 18px)",
							}}
						>
							<li>Privacy Notice</li>
							<li>Terms of Service</li>
							<li>Settings</li>
						</ul>
					</section>
					{/* <section className="flex flex-col">
						<h4
							className="font-[600] mb-[29px] text-[22px]"
							style={{
								fontSize: "clamp(18px, 4vw, 22px)",
							}}
						>
							Our Contact
						</h4>
						<ul
							className="grid gap-3"
							style={{
								fontSize: "clamp(14px, 4vw, 18px)",
							}}
						>
							<li>info@farmplexus.com</li>
							<li>info@farmplexus.com</li>
						</ul>
					</section> */}
					<motion.img
						src="/dots.png"
						alt=""
						className="absolute right-0"
						animate={isAscended ? "ascended" : "initial"}
						variants={variants}
					/>
				</section>
				<hr className="border-[color:var(--grayish-blue)] my-8" />
				<p
					className="text-center mb-8"
					style={{
						fontSize: "clamp(9px, 4vw, 14px)",
					}}
				>
					©2024 Copyright All Rights Reserved by{" "}
					<span className="text-[color:var(--yellow)]">
						AM-Steve House Inc. or its affiliates
					</span>
				</p>
			</section>
		</footer>
	);
}

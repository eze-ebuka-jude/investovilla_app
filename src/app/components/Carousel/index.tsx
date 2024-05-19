/* eslint-disable @next/next/no-img-element */
"use client";

import React from "react";
import styles from "./index.module.scss";
import { twMerge } from "tailwind-merge";
import Button from "../Button";
import { GoArrowRight } from "react-icons/go";
import "react-responsive-carousel/lib/styles/carousel.min.css"; // requires a loader
import { Carousel as CarouselWrapper } from "react-responsive-carousel";
import AwesomeSlider from "react-awesome-slider";
import "react-awesome-slider/dist/styles.css";
import Link from "next/link";

interface PageProps {
	title: string;
	description: string;
	imageLink: string;
}
function Page({ title, description, imageLink }: PageProps) {
	return (
		<section
			className={twMerge(
				"flex sm:h-[500px] h-[650px] lg:h-fit bg-[color:var(--foreground)] relative overflow-hidden",
				styles.banner,
			)}
		>
			<section
				className="z-[1] mx-auto max-w-[1000px] w-full h-full lg:flex-row px-3 flex flex-col"
				style={{
					paddingBlock: "clamp(48px, 4vw, 69px)",
				}}
			>
				<div className="max-w-[641px] w-full flex flex-col items-start">
					<div
						className={twMerge(
							"title-badge text-[color:var(--white)] font-[700]",
						)}
						style={{
							letterSpacing: "3px",
						}}
						data-aos="fade-down"
					>
						Investovilla
					</div>
					<h1
						className="outfit font-[700] text-[72px] leading-[82px] text-white text-left"
						data-aos="fade-up"
						style={{
							fontSize: "clamp(48px, 4vw, 72px)",
							lineHeight: "clamp(48px, 4vw, 82px)",
						}}
					>
						{title}
					</h1>
					<p
						className="text-left text-white capitalize md:my-12 text-[color:var(--text-grey)] my-6"
						data-aos="fade-up"
						style={{
							fontSize: "clamp(12px, 4vw, 14px)",
						}}
					>
						{description}
					</p>
					<div data-aos="flip-up">
						<Link href="/contactUs">
							<Button>
								<div className="flex items-center">
									<span className="mr-2">Get Started Now</span>
									<GoArrowRight className="text-lg" />
								</div>
							</Button>
						</Link>
					</div>
				</div>
				<div className="lg:mt-0 mt-2 hidden lg:flex ml-6">
					<img src={imageLink} alt="" className=" h-[30rem] object-contain" />
				</div>
			</section>
			<div className="absolute top-0 h-full w-full">
				<div className={styles.bannerSharpTop}></div>
				<div className={styles.bannerSharpBottom}></div>
			</div>
		</section>
	);
}

export default function Carousel() {
	return (
		<CarouselWrapper
			autoPlay
			centerMode={false}
			emulateTouch
			infiniteLoop
			showThumbs={false}
			interval={10000}
			statusFormatter={() => ""}
			preventMovementUntilSwipeScrollTolerance
		>
			<Page
				title="Invest in High-Impact Ventures with Guaranteed 100x Return."
				description="Embark on a transformative investment journey with our high-impact ventures, promising not just financial gains but a profound societal change"
				imageLink="/changedMan_1.png"
			/>
			<Page
				title="Maximizing returns with global hectocorn venture financing."
				description="Elevate your investment strategy with our unparalleled risk-adjusted multi-level venture financing into global hectocorns."
				imageLink="/changedMan_2.png"
			/>
			<Page
				title="Revolutionizing startup financing for easy investing and high returns."
				description="From knowhow and training; to cutting-edge technology; to improved inputs; to cheap hassle-free credit; to access to service providers and market."
				imageLink="/changedWoman_1.png"
			/>
		</CarouselWrapper>
	);
}

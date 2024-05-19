"use client";

/* eslint-disable @next/next/no-img-element */
import { motion } from "framer-motion";
import React from "react";
import { FaRegCircleDot } from "react-icons/fa6";
import Button from "../Button";
import { GoArrowRight } from "react-icons/go";
import Link from "next/link";
import "react-responsive-carousel/lib/styles/carousel.min.css"; // requires a loader
import { Carousel as CarouselWrapper } from "react-responsive-carousel";

interface ValuesProps {
	name: string;
}

const Values = ({ name }: ValuesProps) => {
	return (
		<section
			className="bg-[color:var(--dark-grey)] p-3 rounded-[5px] flex items-center"
			data-aos="slide-down"
		>
			<motion.span
				className="w-fit h-fit flex"
				animate={{
					scale: [1, 1.5, 1],
				}}
				style={{
					transformOrigin: "center center",
				}}
				transition={{
					duration: 3,
					repeat: Infinity,
					stiffness: 100,
					repeatType: "reverse",
				}}
			>
				<FaRegCircleDot />
			</motion.span>
			<p className="mx-3">{name}</p>
		</section>
	);
};
export default function OurValuess() {
	return (
		<section
			className="text-white bg-[color:var(--green)] min-h-[400px] pb-8 p-5 relative overflow-hidden"
			style={{
				paddingTop: "clamp(40px, 7vw, 130px)",
			}}
		>
			<section className="container mx-auto text-sm grid lg:grid-cols-2 gap-[80px]">
				<section className="relative">
					<section>
						{/* <div
							className={"text-[color:var(--yellow)] font-[700] title-badge"}
							style={{
								letterSpacing: "3px",
							}}
							data-aos="fade-down"
						>
							Our Theory
						</div> */}
						<h2
							className="outfit font-[700] leading-[1.5]"
							data-aos="slide-down"
							style={{
								fontSize: "clamp(24px, 4vw, 40px)",
							}}
						>
							InvestoVilla Revolutionizes Investing:
						</h2>
						<p className="mt-3 leading-[2]" data-aos="slide-up">
							How About More Reward and Returns But With Less Risk? Yeah,
							Scarcely Did The World Ever Work That Way Until InvestoVilla.
							InvestoVilla Is a Pioneer Investing Platform That Allows You Make
							Multi-Level Risk-Adjusted Investment into Verified High-Impact,
							Execution-Driven, Result-Oriented and De-Risked Venture. We offer
							you Guarantee on Returns, Pipeline Covenant(s), and You Can Now
							Access Your Investment and Portfolio Manager Made Easy on One
							Platform.
						</p>
					</section>

					<div data-aos="flip-up" className="flex w-full justify-end mt-8">
						<Link href="/contactUs">
							<Button>
								<div className="flex items-center">
									<span className="mr-2">Get Started Now</span>
									<GoArrowRight className="text-lg" />
								</div>
							</Button>
						</Link>
					</div>

					<motion.img
						src="/star.png"
						alt=""
						className="absolute bottom-0 right-[-50px]"
						animate={{
							rotate: 360,
							opacity: [0.3, 0, 0.3],
						}}
						transition={{
							duration: 5,
							repeat: Infinity,
							repeatType: "reverse",
							ease: "easeInOut",
						}}
					/>
				</section>
				<section className="row-start-1 lg:row-auto">
					<img
						src="/presentation.jpeg"
						alt=""
						className="rounded-[35px] mt-[30px] rounded-es-[150px] w-full"
					/>

					<motion.img
						// data-aos="slide-down"
						src="/semi-grid.png"
						alt=""
						className="absolute right-0 bottom-0 rotate-[180deg]"
						animate={{
							right: [-100, 0],
							bottom: [100, 0, -10],
							opacity: [1, 0, 1],
						}}
						transition={{
							duration: 2,
							repeat: Infinity,
							repeatType: "reverse",
							ease: "easeInOut",
						}}
					/>
				</section>
			</section>
		</section>
	);
}

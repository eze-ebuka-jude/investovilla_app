"use client";

/* eslint-disable @next/next/no-img-element */
import { motion } from "framer-motion";
import React from "react";
import { FaRegCircleDot } from "react-icons/fa6";
import Button from "../Button";
import { GoArrowRight } from "react-icons/go";
import Link from "next/link";

interface ServiceProps {
	name: string;
	description: string;
	index: number;
	children?: JSX.Element;
}

const Service = ({ name, description, index, children }: ServiceProps) => {
	return (
		<section className="flex justify-between" data-aos="fade-in">
			<section className="flex flex-1">
				<div className="text-[color:var(--yellow)] font-[600] w-[40px] shrink-0">
					0{index}
				</div>
				<div>
					<h1 className="outfit text-[22px] font-[700]">{name}</h1>
					<p className="mt-3">{description}</p>
					{children}
				</div>
			</section>
			<div className="sm:w-[100px] w-[50px] flex justify-end">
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
			</div>
		</section>
	);
};
export default function OurServices() {
	return (
		<section
			className="text-white bg-[color:var(--green)] min-h-[400px] pb-8 p-5 relative"
			style={{
				paddingTop: "clamp(40px, 7vw, 130px)",
			}}
		>
			<section className="container mx-auto text-sm grid lg:grid-cols-2 gap-[80px]">
				<section className="">
					<div
						className={"text-[color:var(--white)] font-[700] title-badge"}
						style={{
							letterSpacing: "3px",
						}}
						data-aos="fade-down"
					>
						Investovilla
					</div>
					<h2
						className="outfit font-[700] leading-[1.5]"
						style={{
							fontSize: "clamp(24px, 4vw, 40px)",
						}}
					>
						What Services We Provide For Your Business
					</h2>
					<img
						src="/work.png"
						alt=""
						className="rounded-[35px] mt-[34px] rounded-es-[150px] w-full"
					/>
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
						// data-aos="slide-down"
						src="/semi-grid.png"
						alt=""
						className="absolute left-0 bottom-0"
						animate={{
							left: [-100, 0],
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
				<section className="relative">
					<Service
						index={1}
						name="What We Do"
						description="How About More Reward and Returns But With Less Risk? Yeah, Scarcely Did The World Ever Work That Way Until InvestoVilla. InvestoVilla Is a Pioneer Investing Platform That Allows You Make Multi-Level Risk-Adjusted Investment into Verified High-Impact, Execution-Driven, Result-Oriented and De-Risked Venture. We offer you Guarantee on Returns, Pipeline Covenant(s), and You Can Now Access Your Investment and Portfolio Manager Made Easy on One Platform."
					/>

					<motion.img
						src="/star.png"
						alt=""
						className="absolute bottom-0 left-[-50px]"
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
			</section>
		</section>
	);
}

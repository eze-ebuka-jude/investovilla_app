"use client";

/* eslint-disable @next/next/no-img-element */
import { motion } from "framer-motion";
import React from "react";
import { FaRegCircleDot } from "react-icons/fa6";
import Button from "../../../components/Button";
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
						className={"text-[color:var(--yellow)] font-[700] title-badge"}
						style={{
							letterSpacing: "3px",
						}}
						data-aos="fade-down"
					>
						Our Services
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
						src="/team.jpg"
						alt=""
						className="rounded-[35px] mt-[34px] rounded-es-[150px] w-full"
					/>
					<div data-aos="flip-up" className="flex w-full justify-end mt-8">
						<Link href={"/contactUs"}>
							<Button className="w-full sm:w-[auto]">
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
						name="Farmplexus Data Co-hub"
						description="This is the Farmplexus' primary data platform and serves as a small synergic and interconnected universe of data as well the outlet where farmers and other ecosystem players can access the data they need in an organized manner. The Data Co-Hub is Farmplexus mother app and is directly linked to the Ask-Plexus and serves as the database that serves Ask-Plexus. The Data Co-Hubs links the rest of the Farmplexus' apps and platforms. Farmers access their data unique protocol and crop yield model via the Data Co-Hub and Ask-Plexus"
					/>
					<hr className="border-0 border-b-[1px] border-[color:var(--grayish-blue)] my-8" />
					<Service
						index={2}
						name="PlexusPyramids"
						description="PlexusPyramids are data-based a standardized storage solution that leverage IoT, AI and Blockchain technology to reduce post-harvest losses and ensuring compliance with market standards; and thus allowing you sell when market prices are most favorable and access instant cheap credit using your stored wares as collateral"
					/>
					<hr className="border-0 border-b-[1px] border-[color:var(--grayish-blue)] my-8" />
					<Service
						index={3}
						name="PlexusPlace"
						description="PlexusPlace is a marketplace that connects farmers with buyers, streamlining the selling process. It offers:"
					>
						<div className="mt-5">
							<ul className="grid gap-[24px]">
								<li className="flex items-center" data-aos="slide-up">
									<span className="shrink-0">
										<img src="/check.png" alt="" />
									</span>
									<span className="ml-3">
										<b className="font-[700] text-[color:var(--yellow)]">
											Market Insights:{" "}
										</b>
										Real-time market prices, demand forecasts, and buyer
										preferences.
									</span>
								</li>
								<li className="flex items-center" data-aos="slide-up">
									<span className="shrink-0">
										<img src="/check.png" alt="" />
									</span>
									<span className="ml-3">
										<b className="font-[700] text-[color:var(--yellow)]">
											Logistics Support:{" "}
										</b>
										Efficient transportation options and logistics management.
									</span>
								</li>
								<li className="flex items-center" data-aos="slide-up">
									<span className="shrink-0">
										<img src="/check.png" alt="" />
									</span>
									<span className="ml-3">
										<b className="font-[700] text-[color:var(--yellow)]">
											Transparent Transactions:{" "}
										</b>
										Direct communication between farmers and buyers for fair and
										transparent transactions in non-aggregated bulk transaction.
									</span>
								</li>
								<li className="flex items-center" data-aos="slide-up">
									<span className="shrink-0">
										<img src="/check.png" alt="" />
									</span>
									<span className="ml-3">
										<b className="font-[700] text-[color:var(--yellow)]">
											Vendors/Service Providers:{" "}
										</b>
										Matchmaking SSPs with vendors and service providers.
									</span>
								</li>
							</ul>
						</div>
					</Service>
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

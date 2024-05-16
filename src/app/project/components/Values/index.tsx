"use client";

/* eslint-disable @next/next/no-img-element */
import { motion } from "framer-motion";
import React from "react";
import { FaRegCircleDot } from "react-icons/fa6";
import Button from "../../../components/Button";
import { GoArrowRight } from "react-icons/go";
import Link from "next/link";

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
					<section className="grid gap-[20px]">
						<Values name="Shared Prosperity" />
						<hr className="border-0 border-b-[1px] border-[color:var(--grayish-blue)]" />
						<Values name="Cutting-edge Innovation and Excellence" />
						<hr className="border-0 border-b-[1px] border-[color:var(--grayish-blue)]" />
						<Values name="Sustainability and Climate" />
						<hr className="border-0 border-b-[1px] border-[color:var(--grayish-blue)]" />
						<Values name="Impact and Scale" />
						<hr className="border-0 border-b-[1px] border-[color:var(--grayish-blue)]" />
						<Values name="Inclusion, Equity, and Equal Opportunity" />
						<hr className="border-0 border-b-[1px] border-[color:var(--grayish-blue)]" />
						<Values name="Trust and Transparency" />
					</section>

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
					<div
						className={"text-[color:var(--yellow)] font-[700] title-badge"}
						style={{
							letterSpacing: "3px",
						}}
						data-aos="fade-down"
					>
						Our Values
					</div>
					<h2
						className="outfit font-[700] leading-[1.5]"
						style={{
							fontSize: "clamp(24px, 4vw, 40px)",
						}}
					>
						What Values and Commitment We Provide For Our Cutomers
					</h2>
					<img
						src="/black-man_1.jpg"
						alt=""
						className="rounded-[35px] mt-[34px] rounded-es-[150px] w-full"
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
			<section
				className="container mx-auto text-sm grid lg:grid-cols-2 gap-[80px]"
				style={{
					marginTop: "clamp(60px, 4vw, 180px)",
				}}
			>
				<section>
					<div
						className={"text-[color:var(--yellow)] font-[700] title-badge"}
						style={{
							letterSpacing: "3px",
						}}
						data-aos="fade-down"
					>
						What we are building
					</div>
					<h2
						className="outfit font-[700] leading-[1.5]"
						style={{
							fontSize: "clamp(24px, 4vw, 40px)",
						}}
					>
						We Are Building Operating System for the food secure Africa and the
						Global Food Powerhouse of the Future
					</h2>
					<p className="mt-3">
						On mission to transition Africa from a hungry continent to a food
						self-sufficient continent and the leading global food powerhouse
						while adding in additional $3 trillion to Africa&apos;s GDP by 2034,
						Farmplexus is a pioneering agtech company offers a comprehensive
						suite of data-driven protocols and services that allow smallholder
						farmers to increase yield per hectare, connect seamlessly to the
						market at fair prices, and incorporate environment-friendly farming
						practices.
					</p>
				</section>
				<section>
					<div
						className={"text-[color:var(--yellow)] font-[700] title-badge"}
						style={{
							letterSpacing: "3px",
						}}
						data-aos="fade-down"
					>
						Our Theory
					</div>
					<h2
						className="outfit font-[700] leading-[1.5]"
						style={{
							fontSize: "clamp(24px, 4vw, 40px)",
						}}
					>
						Our Theory Of Change:
					</h2>
					<p className="mt-3">
						Africa historically underperforms when it comes to agricultural
						productivity. Using tomatoes as an example, the PwC reports that
						while Nigeria on average produces between 2 to 7 tons per hectare
						with a national average of 3.91 ton/ha, the Netherlands cultivates
						yields of up to 507.04ton/ha. Our solution is constructed on
						proposition that if farmers are empowered with right skills and
						knowledge and provided with all the resource they need and provided
						with data protocols to measure all the farm productivity factors and
						provide them step-by-step guidance that will naturally increase
						yield per hectare. With data-based ecosystem, new levels of
						efficiency will emerge to drive down production cost and crystalize
						the best connecting points between the markets and the farms and
						reduce wastage. With low-cost sustainability practices in place,
						waste reduce and yield per hectare increased we will require less
						(less, in factor of tens) including less land and forest to grow
						enough food for Africa and sustain significant prosperity for our
						rural economies and farmers.
					</p>
				</section>
			</section>
		</section>
	);
}

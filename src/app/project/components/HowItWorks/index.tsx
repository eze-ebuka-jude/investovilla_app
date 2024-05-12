"use client";

import React, { useState } from "react";
import { IoChevronForward } from "react-icons/io5";
import styles from "../Carousel/index.module.scss";
import { twMerge } from "tailwind-merge";

interface AccordionProps {
	index: number;
	title: string;
	description: string;
}
const Accordion = ({ index, title, description }: AccordionProps) => {
	const [open, setOpen] = useState<boolean>(false);
	return (
		<div className="h-fit">
			<div
				className="bg-[color:var(--greenish-blue)] min-h-[56px] h-full rounded-[10px] flex w-full px-5 py-3 items-center"
				data-aos="slide-up"
				onClick={() => setOpen(!open)}
			>
				<span className="text-[color:var(--yellow)] shrink-0 mr-3 font-[800]">
					Step 0{index}
				</span>
				<div className="flex-1 flex items-center justify-between">
					<span className="flex-1 flex font-[600]">{title}</span>
					<IoChevronForward
						className={twMerge(
							"ml-5 transition-all duration-300",
							open && "rotate-[90deg]",
						)}
					/>
				</div>
			</div>
			<div
				className={twMerge(
					"leading-[2.0] overflow-hidden transition-all duration-300",
					open ? "max-h-[200px]" : "max-h-[0px]",
				)}
			>
				<div className="p-5">{description}</div>
			</div>
		</div>
	);
};
export default function HowItWorks() {
	return (
		<section
			className="text-white bg-[color:var(--green)] min-h-[400px] pb-8 p-5 relative overflow-hidden"
			style={{
				paddingBlock: "clamp(40px, 7vw, 130px)",
			}}
		>
			<div className="absolute top-0 h-full w-full">
				<div className={styles.bannerSharpTop}></div>
				<div className={styles.bannerSharpBottom}></div>
			</div>
			<section className="z-[10] container mx-auto text-sm grid lg:grid-cols-2 gap-[20px] sm:gap-[80px]">
				<section>
					<div
						className={"text-[color:var(--yellow)] font-[700] title-badge"}
						style={{
							letterSpacing: "3px",
						}}
						data-aos="fade-down"
					>
						Get Started
					</div>
					<h2
						className="outfit font-[700] leading-[1.5]"
						style={{
							fontSize: "clamp(24px, 4vw, 40px)",
						}}
					>
						How It Works
					</h2>
					<p
						className="text-left text-white capitalize text-[color:var(--text-grey)] my-6"
						data-aos="fade-up"
						style={{
							fontSize: "clamp(12px, 4vw, 14px)",
						}}
					>
						Follow this few steps to get started.
					</p>
				</section>
				<section className="grid gap-5">
					<Accordion
						index={1}
						title="Create or Join a farm cluster"
						description="To make economic sense for mechanization and digitalization, the minimum farm cluster size is 50 to 100 hectares."
					/>
					<Accordion
						index={2}
						title="Register Your Farm Cluster on the Farmplexus Platform"
						description="Register online even from a feature phone. For now, we can only work with farmers in selected locations in Nigeria. Soon, anyone can join from anywhere in Africa."
					/>
					<Accordion
						index={3}
						title="Get indexed and our funding approval"
						description="Once you update your plan in an easy-to-follow on the platform in matter of minutes and select a crop yield model, A unique business, financial and action plan is generated for both you and your farm cluster provided you have been geo-tagged and already sent your soil and other samples for analysis. You will get approval for the needed funding; farm inputs, training/capacity building, and we will deploy all you need to farm successfully to your doorstep."
					/>
					<Accordion
						index={4}
						title="Farming and Monitoring"
						description="Follow the data and farm protocol given to you. We use technology, your periodic data capture and data analytics to monitor your farm and increase your productivity and secure buyers before harvest."
					/>
					<Accordion
						index={5}
						title="Harvest as scheduled and Off-take"
						description="If you follow the protocol religiously your crops should be ready for harvest as schedule with a usual minimal variation of few days. Harvest as scheduled and if you choose to sell with us we off take from you from the farm or at our Pyramid."
					/>
					<Accordion
						index={6}
						title="Store and Sell"
						description="We help you with best in class kind of storage and prepare your produce to meet buyers’ specific and other trade requirements. You keep track of your produce in real-time from our app including the physical state on daily/weekly basis. We keep updating you on market prices and whenever it’s the best time. You can then sell or ask us to sell for you."
					/>
					<Accordion
						index={7}
						title="Gain more revenue and profit and begin the cycle again"
						description="If you have done a good job and if we [Farmplexus] have done a great job you should have a enough to resources to kickstart Farming without needing bundled financing from us, so you can buy the data protocol from our Data Hub and storage from PlexusPyramids as applicable. If for personal reasons you still need the funding you now have credit score to access very cheap credit from our partners and your cluster can ask for funding from us again."
					/>
				</section>
			</section>
		</section>
	);
}

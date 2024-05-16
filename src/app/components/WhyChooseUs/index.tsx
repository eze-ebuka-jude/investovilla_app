import React from "react";
import { VscGraph } from "react-icons/vsc";
import { LuLeaf } from "react-icons/lu";
import { FaRegCheckCircle } from "react-icons/fa";
import { GrGroup } from "react-icons/gr";
import { PiHandshake } from "react-icons/pi";
import { GoShield } from "react-icons/go";
import { AiOutlineLineChart } from "react-icons/ai";
import { IoCopyOutline } from "react-icons/io5";
import { IoIosLink } from "react-icons/io";

interface ReasonProps {
	icon: JSX.Element;
	title: string;
	description: string;
}
const Reason = ({ icon, title, description }: ReasonProps) => {
	return (
		<div data-aos="zoom-in" className="w-full h-full cursor-pointer">
			<div className="w-full h-full hover:shadow-xl shadow-lg rounded-lg hover:scale-110 hover:rotate-3 transition-all ease-in-out duration-500 p-3 text-xs leading-[1.5] bg-[color:var(--hover-grey)]">
				<div className="flex items-center justify-center">{icon}</div>
				<h1 className="font-[700] text-center outfit text-lg mb-3 text-[color:var(--foreground)]">
					{title}
				</h1>
				<p>{description}</p>
			</div>
		</div>
	);
};
export default function WhyChooseUs() {
	return (
		<section
			className="bg-[color:var(--white)] min-h-[400px] p-5"
			style={{
				paddingBlock: "clamp(40px, 7vw, 80px)",
			}}
		>
			<section className="container mx-auto ">
				<h1
					className="outfit text-center font-[700] mb-8"
					data-aos="fade-down"
					style={{
						fontSize: "clamp(24px, 4vw, 40px)",
					}}
				>
					Why Choose Us?
				</h1>
				<section className="grid lg:gap-[40px] gap-[20px] sm:grid-cols-3">
					<Reason
						icon={
							<VscGraph className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Game-changing Metric System"}
						description="InvestoVilla offers you disruptive metric system that allow you track daily venture activities to your equity, make investing very inclusive and offer new liquidation preferences and options that never thought would be possible otherwise."
					/>
					<Reason
						icon={
							<IoCopyOutline className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Transparency and Trust"}
						description="Key track of important KPI and seamlessly follow key decision and activities in your portfolio as you choose. You can now effectively hold your founders more accountable on the quality of their stewardship and as well better support."
					/>
					<Reason
						icon={
							<IoIosLink className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Seamless Integration"}
						description="All the tools that you need to make your investment and management your portfolio in now in one place. If you are an LP, you no longer need a GP: our groundbreaking Blockchain-based AI/Data Analytics allows you make the best funding decision and monitor your investments."
					/>
				</section>
			</section>
		</section>
	);
}

import React from "react";
import { VscGraph } from "react-icons/vsc";
import { LuLeaf } from "react-icons/lu";
import { FaRegCheckCircle } from "react-icons/fa";
import { GrGroup } from "react-icons/gr";
import { PiHandshake } from "react-icons/pi";
import { GoShield } from "react-icons/go";
import { AiOutlineLineChart } from "react-icons/ai";
import { IoCopyOutline } from "react-icons/io5";

interface ReasonProps {
	icon: JSX.Element;
	title: string;
	description: string;
}
const Reason = ({ icon, title, description }: ReasonProps) => {
	return (
		<div data-aos="zoom-in" className="w-full h-full cursor-pointer">
			<div className="border border-[color:var(--hover-grey)] w-full h-full hover:shadow-xl shadow-lg rounded-lg hover:scale-110 hover:rotate-3 transition-all ease-in-out duration-500 p-3 text-xs leading-[1.5] bg-[color:var(--hover-grey)]">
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
				<section className="grid lg:gap-[40px] gap-[20px] lg:grid-cols-4 sm:grid-cols-2">
					<Reason
						icon={
							<VscGraph className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Eco System"}
						description="By joining Farmplexus you become a member of a powerful ecosystem where you are empowered to compete favorably at local and global levels in the Industry 4.0. You can access all you need from service providers, input vendor, credit, training, buyers, logistics providers, etc. all in one place and at the best market term and cutting unnecessary costs."
					/>
					<Reason
						icon={
							<IoCopyOutline className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Innovation"}
						description="Gain access to simplified cutting-edge technology and market advances. From new research to new tools to new machines to new technology …to new market models; you become empowered to access and leverage them by joining Farmplexus."
					/>
					<Reason
						icon={
							<AiOutlineLineChart className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"> 10x Profit"}
						description="Besides growing more food with less, we ensure to cost stay as minimal as possible and that you have less waste and that you sell at the best market prices. So when you add yield increase, increased efficiency plus lowered cost plus reduced wastage and best market price, you should, at least, earn 10x your baseline profit"
					/>
					<Reason
						icon={
							<LuLeaf className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Sustainability"}
						description="You help save our planet when you incorporate sustainable practices into your farming and also help us save more forest from being deforested by growing more food on fewer hectares. You also help product wild life and our ecosystem despite our fast growing population increasing demand for food"
					/>
					<Reason
						icon={
							<FaRegCheckCircle className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Impact"}
						description="You become leading member of the front driving the revolution of powering Africa out hunger and poverty to becoming food self-sufficient and then transitioning to the ultimate global food powerhouse and evolving the most prosperous rural economies in the world"
					/>
					<Reason
						icon={
							<GrGroup className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Inclusion"}
						description="We are designed to make sure no one is left behind. Whether or not, you are literate or you have the means or know somebody, we speak your language and we trust you enough that our friends can lend you money until you harvest and make gain. If you are young person or woman without land, our clustering model allow you to have land to farm"
					/>
					<Reason
						icon={
							<PiHandshake className="color-[color:var(--foreground)] text-4xl" />
						}
						title={"Reach"}
						description="We know where you live. We find you there no matter how remote, whether it is sending you online contents in offline feature phone in real-time or delivering your farm inputs at your doorstep or taking off your produce, we know your address."
					/>
					<Reason
						icon={
							<GoShield className="color-[color:var(--foreground)] text-3xl" />
						}
						title={"Guarantee"}
						description="We bet that nothing will go wrong. Our Crop Yield Model is trained to deliver up to 95% accuracy. We work round the clock to ensure we find upcoming event and alert you ahead of time with solutions. We focus on identifying new risks and finding innovative way to de-risk you. We are happy to get paid from your profit if you so choose."
					/>
				</section>
			</section>
		</section>
	);
}

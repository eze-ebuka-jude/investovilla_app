"use client";

import React from "react";
import CountUp from "react-countup";

export default function CountMetrics() {
	return (
		<section className="min-h-[200px] py-5 w-full bg-[color:var(--white)] flex items-center px-8">
			<section className="grid lg:grid-cols-5 sm:grid-cols-3 gap-[40px] w-full">
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={2425} duration={3} />+ */}
						<span>$3 trillion by 2034</span>
					</div>
					<small className="font-[500] lg:text-center">
						Projected Market Size
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={98.01} duration={3} />% */}
						<span>$2 trillion</span>
					</div>
					<small className="font-[500] lg:text-center">
						Target Market Add by Farmplexus
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={99} duration={3} />% */}
						<span>$1 trillion by 2030 (AfDB)</span>
					</div>
					<small className="font-[500] lg:text-center">
						Total Market without Farmplexus
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={67} duration={3} />+ */}
						<span>2 million (2034)</span>
					</div>
					<small className="font-[500] lg:text-center">No of Hectare Financed</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={23} duration={3} />+ */}
						<span>1 million (2034)</span>
					</div>
					<small className="font-[500] lg:text-center">
						No of Farmers Support
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={23} duration={3} />+ */}
						<span>4 million</span>
					</div>
					<small className="font-[500] lg:text-center">
						No of Hectare of Forest Saved from Deforestation
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px] text-center">
						{/* <CountUp end={23} duration={3} />+ */}
						<span>$25m Facility (LP); &gt;$100m Customer-Funded Vehicle (48months)</span>
					</div>
					<small className="font-[500] lg:text-center">
						Currennt Financing
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={23} duration={3} />+ */}
						<span>100 million Metric tons (2027)</span>
					</div>
					<small className="font-[500] lg:text-center">
						Quantity of Food Produced
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[15px]">
						{/* <CountUp end={23} duration={3} />+ */}
						<span>75 million Metric tons (2027)</span>
					</div>
					<small className="font-[500] lg:text-center">
						Quantity of Food Saved from Wastage
					</small>
				</div>
			</section>
		</section>
	);
}

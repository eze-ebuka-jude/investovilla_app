"use client";

import React from "react";
import CountUp from "react-countup";

export default function CountMetrics() {
	return (
		<section className="min-h-[200px] py-5 w-full bg-[color:var(--white)] flex items-center px-8">
			<section className="grid lg:grid-cols-5 sm:grid-cols-3 gap-[40px] w-full">
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[40px] text-[color:var(--blue)]">
						<CountUp end={2425} duration={3} />+
					</div>
					<small className="font-[500] lg:text-center">
						Completed Projects
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[40px] text-[color:var(--blue)]">
						<CountUp end={98.01} duration={3} />%
					</div>
					<small className="font-[500] lg:text-center">
						Customer Satisfied
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[40px] text-[color:var(--blue)]">
						<CountUp end={99} duration={3} />%
					</div>
					<small className="font-[500] lg:text-center">
						Conversion Rate Increased
					</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[40px] text-[color:var(--blue)]">
						<CountUp end={67} duration={3} />+
					</div>
					<small className="font-[500] lg:text-center">Global Awards</small>
				</div>
				<div className=" flex lg:items-center justify-center flex-col leading-[40px]">
					<div className="font-[700] text-[40px] text-[color:var(--blue)]">
						<CountUp end={23} duration={3} />+
					</div>
					<small className="font-[500] lg:text-center">
						Total Happy Customers
					</small>
				</div>
			</section>
		</section>
	);
}

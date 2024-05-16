/* eslint-disable @next/next/no-img-element */
import React from "react";
import Navigation from "../Navigation";

export default function Header() {
	return (
		<header className="z-[10] w-full bg-[color:var(--white)] md:h-[97.5px] h-[70.7969px] flex items-center px-3 py-3 sticky top-0">
			<section className="container mx-auto relative h-full justify-between items-center flex">
				<img src="/investovilla-logo.png" alt="" className="h-[40px]" />
				<Navigation />
			</section>
		</header>
	);
}

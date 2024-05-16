"use client";

import React, { useState } from "react";
import Button from "../../../components/Button";
import { GoArrowUpRight } from "react-icons/go";
import { CiLogin } from "react-icons/ci";
import { RxHamburgerMenu } from "react-icons/rx";
import MobileNavigation from "../MobileNavigation";
import Link from "next/link";

export default function Navigation() {
	const toggleState = useState<boolean>(false);
	return (
		<nav className="flex-1 z-[1]">
			<ul className="items-center font-[600] lg:flex hidden">
				<div className="flex-1 justify-center flex items-center">
					<Link href="/investovilla">
						<li className="mx-3">Investovilla</li>
					</Link>
					<Link href="/project">
						<li className="mx-3 text-[color:var(--foreground)]">Project</li>
					</Link>
				</div>
				<div className="flex items-center">
					<li className="mx-3">
						<Link href={"https://investovilla.amstevehouse.com/auth/login/"}>
							<Button className="bg-transparent border-[color:var(--foreground)] border-[1px] text-[color:var(--foreground)] ">
								<div className="flex items-center">
									<span className="mr-2">Login</span>
									<CiLogin className="text-lg text-[color:var(--foreground)]" />
								</div>
							</Button>
						</Link>
					</li>
					<li className="mx-3">
						<Link href="/contactUs">
							<Button>
								<div className="flex items-center">
									<span className="mr-2">Get Started Now</span>
									<GoArrowUpRight className="text-lg" />
								</div>
							</Button>
						</Link>
					</li>
				</div>
			</ul>
			<div
				className="justify-end items-center lg:hidden flex"
				onClick={() => toggleState[1](true)}
			>
				<RxHamburgerMenu className="text-2xl cursor-pointer" />
			</div>
			<MobileNavigation toggleState={toggleState} />
		</nav>
	);
}

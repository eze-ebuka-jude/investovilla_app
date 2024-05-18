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

	const [projectDropdown, setProjectDropdown] = useState<boolean>(false)

	const toggleDropdown = () => {
		setProjectDropdown(prevState => !prevState)
	}

	return (
		<nav className="flex-1 z-[1]">
			<ul className="items-center font-[600] lg:flex hidden">
				<div className="flex-1 justify-center flex items-center">
					<Link href="/investovilla">
						<li className="mx-3">Investovilla</li>
					</Link>
					{/* <Link href="/project">
						<li className="mx-3 text-[color:var(--foreground)]">Project</li>
					</Link> */}
					<li className='flex h-[26px] my-1 items-center font-[700] hover:bg-white hover:text-[#025750] cursor-pointer transition-all duration-300' onClick={() => toggleDropdown()}>
						<span>Projects</span>             
					</li>
					<div className={`${projectDropdown ? 'block' : 'hidden' } transition-all duration-500 pt-1 lg:absolute lg:rounded-md lg:ml-[11rem] lg:shadow-md lg:bg-white lg:transform lg:translate-y-full lg:group-hover:block lg:max-w-md`}>
						<ul className="bg-dark-soft lg:bg-transparent text-center flex flex-col shadow-lg rounded-lg overflow-hidden"> 
							<Link href="/project">
								<li 
									className='hover:bg-black hover:text-white px-4 py-2  lg:text-dark-soft'
								>
									Farmplexus
								</li>
							</Link>
						</ul>
					</div>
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

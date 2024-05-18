"use client";

/* eslint-disable @next/next/no-img-element */
import React, { useState } from "react";
import Modal from "../../../components/Modal";
import Close from "../../../components/Close";
import Button from "../../../components/Button";
import { CiLogin } from "react-icons/ci";
import { VscMail } from "react-icons/vsc";
import { MdPhone } from "react-icons/md";
import { motion } from "framer-motion";
import { ReactState } from "../../../../utils/types";
import { GoArrowRight } from "react-icons/go";
import Link from "next/link";

export default function MobileNavigation({
	toggleState,
}: {
	toggleState: ReactState<boolean>;
}) {
	const [open, setOpen] = toggleState;

	const [projectDropdown, setProjectDropdown] = useState<boolean>(false)

	const toggleDropdown = () => {
		setProjectDropdown(prevState => !prevState)
	}

	const variants = {
		open: { width: "100%", opacity: 1 },
		closed: { width: "0%", opacity: 0 },
	};

	const toggleSidebar = () => {
		setOpen(!open);
	};

	return (
		<Modal
			toggled={open}
			contentClassName="flex justify-end item-start h-[100dvh] bg-transparent p-0 m-0"
			className="z-[99] p-0 mt-0 lg:hidden"
			onClose={toggleSidebar}
		>
			<motion.div
				initial="closed"
				animate="open"
				exit="closed"
				variants={variants}
				className="bg-white max-w-[400px] w-full h-screen fixed top-0 px-[25px] flex flex-col pb-16"
			>
				<header className="flex justify-between w-full items-center py-3">
					<img src="/investovilla-logo.png" alt="" className="h-[30px]" />
					<span className="translate-x-[10px]">
						<Close onClick={toggleSidebar} />
					</span>
				</header>
				<hr className="border-grey border-[0px] border-b-[1px]" />
				<section className="flex flex-1">
					<ul className="items-center font-[700] flex flex-col flex-1">
						<div className="flex flex-1 items-start w-full py-3 flex-col">
							<div>
								<li className="h-[56px] flex items-center font-[700]">
									Investovilla
								</li>
								{/* <li className="h-[56px] flex items-center font-[700]">
									Project
								</li> */}
								<li className='flex h-[26px] my-1 items-center font-[700] hover:bg-white hover:text-[#025750] transition-all duration-300' onClick={() => toggleDropdown()}>
                                    <span>Projects</span>             
                                </li>
                                <div className={`${projectDropdown ? 'block' : 'hidden' } lg:hidden transition-all duration-500 pt-1 lg:absolute lg:bottom-0 lg:right-0 lg:transform lg:translate-y-full lg:group-hover:block w-max`}>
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
							<hr className="border-grey border-[0px] border-b-[1px] w-full my-5 mb-8" />
							<section className="grid gap-3">
								<li className="flex items-center">
									<VscMail className="text-lg" />
									<span className="ml-3">info@farmplexus.com</span>
								</li>
								<li className="flex items-center">
									<MdPhone />
									<span className="ml-3">+234 903 320 5259</span>
								</li>
							</section>
							{/* <ul className="social-profile list-style flex items-center mt-8">
								<li className="w-[32px] h-[32px] rounded-[2px] bg-[color:var(--foreground)] flex items-center justify-center mr-3">
									<a className="facebook" target="_blank" href="#">
										<TiSocialFacebook className="text-white text-lg" />
									</a>
								</li>
								<li className="w-[32px] h-[32px] rounded-[2px] bg-[color:var(--foreground)] flex items-center justify-center mr-3">
									<a className="facebook" target="_blank" href="#">
										<TiSocialLinkedin className="text-white text-2xl" />
									</a>
								</li>
								<li className="w-[32px] h-[32px] rounded-[2px] bg-[color:var(--foreground)] flex items-center justify-center mr-3">
									<a className="facebook" target="_blank" href="#">
										<TiSocialInstagram className="text-white text-lg" />
									</a>
								</li>
								<li className="w-[32px] h-[32px] rounded-[2px] bg-[color:var(--foreground)] flex items-center justify-center mr-3">
									<a className="facebook" target="_blank" href="#">
										<TiSocialYoutube className="text-white text-lg" />
									</a>
								</li>
							</ul> */}
						</div>
						<div className="grid gap-3 w-full pb-3">
							<li className="w-full">
								<Button className="w-full bg-transparent border-[color:var(--foreground)] border-[1px] text-[color:var(--foreground)] ">
									<div className="flex items-center justify-between">
										<span className="mr-2">Login</span>
										<CiLogin className="text-lg text-[color:var(--foreground)]" />
									</div>
								</Button>
							</li>
							<li className="shrink-0 w-full">
								<Link href={"/contactUs"}>
									<Button className="w-full sm:w-[auto]">
										<div className="flex items-center">
											<span className="mr-2">Get Started Now</span>
											<GoArrowRight className="text-lg" />
										</div>
									</Button>
								</Link>
							</li>
						</div>
					</ul>
				</section>
			</motion.div>
		</Modal>
	);
}

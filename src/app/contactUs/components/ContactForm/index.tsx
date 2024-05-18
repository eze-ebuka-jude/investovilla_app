"use client";

import { FormEventHandler, useState } from "react";
import { toast } from "react-toastify";

export const ContactUs = () => {
	const [loading, setLoading] = useState<boolean>(false);
	const [contact, setContact] = useState<{
		firstName: string;
		lastName: string;
		email: string;
		phoneNumber: number;
		linkedInProfile: string,
		organization: string,
		role: string,
		message: string;
	}>({
		firstName: "",
		lastName: "",
		email: "",
		phoneNumber: Number(""),
		linkedInProfile: "",
		organization: "",
		role: "",
		message: "",
	});

	const validateEmail = (email: string) => {
		const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		return emailRegex.test(email)
	}

	const handleSubmit: FormEventHandler = async (
		e: React.FormEvent<HTMLInputElement>,
	) => {
		e.preventDefault();
		setLoading(true);
		const result = await fetch("/api/reach-out", {
			method: "POST",
			mode: "cors",
			cache: "no-cache",
			credentials: "same-origin",
			headers: {
				"Content-Type": "application/json",
			},
			redirect: "follow",
			referrerPolicy: "no-referrer",
			body: JSON.stringify(contact),
		});
		const data = await result.json();
		toast.success("Message Sent");
		setLoading(false);
	};

	return (
		<section className="container mx-auto px-5 py-10">
			<div className="w-full max-w-lg mx-auto">
				<h1 className="font-roboto text-2xl font-bold text-center text-[#333333] mb-8">
					Invest With Us
				</h1>
				<form onSubmit={handleSubmit} action={"#"}>
					<div className="flex flex-row w-full gap-x-7">
						<div className="flex flex-col mb-6 w-[47%]">
							<label
								htmlFor="firstName"
								className="text-[#333333] font-semibold block "
							>
								First Name <span className="text-red-500">*</span>
							</label>
							<input
								type="text"
								id="firstName"
								onChange={(e) =>
									setContact({ ...contact, firstName: e.target.value })
								}
								placeholder="Enter First Name"
								className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 font-semibold block
                            outline-none border ${
															contact.firstName?.length >= 6 &&
															"border-green-500"
														}`}
									required
							/>
						</div>
						<div className="flex flex-col mb-6 w-[47%]">
							<label
								htmlFor="lastName"
								className="text-[#333333] font-semibold block"
							>
								Last Name <span className="text-red-500">*</span>
							</label>
							<input
								type="text"
								id="lastName"
								onChange={(e) =>
									setContact({ ...contact, lastName: e.target.value })
								}
								placeholder="Enter Last Name"
								className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 font-semibold block
                            outline-none border ${
															contact.lastName?.length >= 6 &&
															"border-green-500"
														}`}
									required
							/>
						</div>
					</div>

					<div className="flex flex-col mb-6 w-full">
						<label
							htmlFor="email"
							className="text-[#333333] font-semibold block after:content-[' *'] after:color-red-300"
						>
							Email Address <span className="text-red-500">*</span>
						</label>
						<input
							type="email"
							id="email"
							onChange={(e) =>
								setContact({ ...contact, email: e.target.value })
							}
							placeholder="Enter Email Address"
							className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 w-full font-semibold block
                        outline-none border ${
													contact.email?.includes("@") && "border-green-500"
												}`}
							required
						/>
						{!validateEmail && <span className="text-red-500">Please enter a valid email address</span>}
					</div>
					<div className="flex flex-col mb-6 w-full">
						<label
							htmlFor="phone-number"
							className="text-[#333333] font-semibold block"
						>
							WhatsApp/Phone Number
						</label>
						<input
							type="number"
							id="phone-number"
							onChange={(e) =>
								setContact({ ...contact, phoneNumber: Number(e.target.value) })
							}
							placeholder="Enter Phone Number"
							className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 w-full font-semibold block
                        	outline-none border ${
								contact.phoneNumber &&
								"border-green-500"
							}`}
							required					
						/>
					</div>

					<div className="flex flex-col mb-6 w-full">
						<label
							htmlFor="linkedInProfile"
							className="text-[#333333] font-semibold block"
						>
							LinkedIn Profile
						</label>
						<input
							type="text"
							id="linkedIn Profile"
							onChange={(e) =>
								setContact({ ...contact, linkedInProfile: e.target.value })
							}
							placeholder="Link to your LinkedIn Profile"
							className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 w-full font-semibold block
						outline-none border ${
														contact.linkedInProfile?.length >= 6 &&
														"border-green-500"
													}`}
								required
						/>
					</div>

					<div className="flex flex-col mb-6 w-full">
						<label
							htmlFor="organization"
							className="text-[#333333] font-semibold block"
						>
							Organization
						</label>
						<input
							type="text"
							id="organization"
							onChange={(e) =>
								setContact({ ...contact, organization: e.target.value })
							}
							placeholder="Enter Organization"
							className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 font-semibold block
						outline-none border ${
														contact.organization?.length >= 6 &&
														"border-green-500"
													}`}
								required
						/>
					</div>

					<div className="flex flex-col mb-6 w-full">
						<label
							htmlFor="linkedInProfile"
							className="text-[#333333] font-semibold block"
						>
							Position/Role
						</label>
						<input
							type="text"
							id="linkedIn Profile"
							onChange={(e) =>
								setContact({ ...contact, linkedInProfile: e.target.value })
							}
							placeholder="Link to your LinkedIn Profile"
							className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 font-semibold block
						outline-none border ${
														contact.linkedInProfile?.length >= 6 &&
														"border-green-500"
													}`}
								required
						/>
					</div>
					
					<div className="flex flex-col mb-6 w-full">
						<label
							htmlFor="message"
							className="text-[#333333] font-semibold block"
						>
							Your Message <span className="text-red-500">*</span>
						</label>
						<textarea
							id="lastName"
							onChange={(e) =>
								setContact({ ...contact, message: e.target.value })
							}
							placeholder="Drop a message with us"
							className={`placeholder:text-[#c4c4c4] text-black mt-3 rounded-lg px-5 py-4 w-full font-semibold block
                        outline-none border ${
													contact.message?.length >= 6 && "border-green-500"
												}`}
							required
						/>
					</div>

					<div className="justify-center mx-auto">
						<button
							type="submit"
							disabled={
								!contact.firstName ||
								!contact.lastName ||
								!contact.email ||
								!contact.message ||
								!contact.linkedInProfile || !contact.organization || !contact.role || !contact.phoneNumber
							}
							className="bg-[#025750] text-white font-bold w-[50%] text-lg py-4 rounded-lg my-6 disabled:opacity-70 disabled:cursor-not-allowed"
						>
							{loading ? "Sending..." : "Send Message"}
						</button>
					</div>
				</form>
			</div>
		</section>
	);
};

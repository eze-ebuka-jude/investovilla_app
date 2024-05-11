import React from "react";
import { twMerge } from "tailwind-merge";

interface ButtonProps {
	children: JSX.Element;
	className?: string;
}
export default function Button({ children, className }: ButtonProps) {
	return (
		<button
			className={twMerge(
				"rounded-[10px] px-[32px] h-[54px] bg-[color:var(--foreground)] text-white",
				className,
			)}
		>
			{children}
		</button>
	);
}

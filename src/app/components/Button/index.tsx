import React, { HTMLProps } from "react";
import { twMerge } from "tailwind-merge";
import { HTMLAttributes } from "react";

interface ButtonProps extends Partial<HTMLAttributes<HTMLButtonElement>> {
	children: JSX.Element;
	className?: string;
	disabled?: boolean;
}
export default function Button({
	children,
	className,
	disabled,
	...props
}: ButtonProps) {
	return (
		<button
			className={twMerge(
				"rounded-[10px] px-[32px] h-[54px] bg-[color:var(--foreground)] text-white",
				className,
				disabled && "bg-[grey]",
			)}
			disabled={disabled}
			{...props}
		>
			{children}
		</button>
	);
}

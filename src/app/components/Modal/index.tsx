"use client";

import { useRef } from "react";
import { twMerge } from "tailwind-merge";
import Portal from "../Portal";

interface ModalProps {
	className?: string;
	// eslint-disable-next-line no-unused-vars
	onClose?: (arg?: any) => void;
	contentClassName?: string;
	toggled?: boolean;
	children: JSX.Element | JSX.Element[];
}
function Modal({
	children,
	onClose,
	className,
	contentClassName,
	toggled,
}: ModalProps) {
	const modalDialogue = useRef<HTMLDivElement | null>(null);

	/**
	 * @name handleClickout
	 * @description
	 * @param {object} event
	 * @returns {void}
	 */
	const handleClickout = (event: MouseEvent): void => {
		if (!modalDialogue.current) return;
		if (modalDialogue.current !== (event as any).target) return;
		if (onClose) onClose();
	};

	if (!toggled) return null;
	return (
		<Portal elementId="modal">
			<div
				onClick={handleClickout as any}
				onKeyDown={() => {}}
				role="button"
				tabIndex={-1}
				className={twMerge(
					"w-[100dvw] h-[100dvh] flex md:items-center items-end justify-center  bg-black bg-opacity-[0.5] fixed top-0 left-0 overflow-auto",
					className,
				)}
				ref={modalDialogue}
			>
				<div
					className={twMerge(
						"h-fit bg-white w-[100dvw] lg:rounded-[10px] rounded-none sm:rounded-[10px] rounded-t-[10px] max-h-[97dvh]",
						contentClassName,
					)}
				>
					{children}
				</div>
			</div>
		</Portal>
	);
}

export default Modal;

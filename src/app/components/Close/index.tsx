import React from "react";
import { LiaTimesSolid } from "react-icons/lia";

export default function Close({ onClick }: { onClick: () => void }) {
	return (
		<div
			className="w-[40px] h-[40px] rounded-full bg-red flex items-center justify-center hover:bg-[color:var(--hover-grey)] cursor-auto"
			onClick={onClick}
		>
			<LiaTimesSolid className="text-2xl" />
		</div>
	);
}

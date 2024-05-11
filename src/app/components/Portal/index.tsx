import { SetStateAction, useEffect, useState, memo } from "react";
import { createPortal } from "react-dom";

interface PortalProps {
	elementId: string;
	children?: JSX.Element | JSX.Element[];
}
const Portal = ({ children, elementId }: PortalProps): any => {
	const [mounted, setAsMounted] = useState(false);
	const [container, setContainer] = useState(null as Element | null);

	/**
	 * @name useEffect
	 * @description Set component as mounted on the client
	 * @returns {Function} Clean up
	 */
	useEffect(() => {
		setAsMounted(true);
		setContainer(
			document.querySelector(`#${elementId}`) as SetStateAction<Element | null>,
		);
	}, [elementId]);

	if (mounted && container !== null) {
		return createPortal(children, container);
	}
	return "";
};

export default memo(Portal);

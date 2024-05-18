"use client";

import { useCallback, useRef, useState } from "react";
import { useResizeObserver } from "@wojtekmaj/react-hooks";
import { pdfjs, Document, Page } from "react-pdf";
import "react-pdf/dist/esm/Page/AnnotationLayer.css";
import "react-pdf/dist/esm/Page/TextLayer.css";
import HTMLFlipBook from "react-pageflip";
import Button from "../Button";
import { AiOutlineArrowRight, AiOutlineArrowLeft } from "react-icons/ai";

import type { PDFDocumentProxy } from "pdfjs-dist";
import { twMerge } from "tailwind-merge";

pdfjs.GlobalWorkerOptions.workerSrc = new URL(
	"pdfjs-dist/build/pdf.worker.min.js",
	import.meta.url,
).toString();

const options = {
	cMapUrl: "/cmaps/",
	standardFontDataUrl: "/standard_fonts/",
};

const resizeObserverOptions = {};

const maxWidth = 800;

type PDFFile = string | File | null;

export default function Sample() {
	const [file, setFile] = useState<PDFFile>("/test.pdf");
	const [numPages, setNumPages] = useState<number>(0);
	const [containerRef, setContainerRef] = useState<HTMLElement | null>(null);
	const [containerWidth, setContainerWidth] = useState<number>();
	const flipBook = useRef<any>(null);
	const [currentPage, setCurrentPage] = useState(0);

	const onResize = useCallback<ResizeObserverCallback>((entries) => {
		const [entry] = entries;

		if (entry) {
			setContainerWidth(entry.contentRect.width);
		}
	}, []);

	useResizeObserver(containerRef, resizeObserverOptions, onResize);

	function onFileChange(event: React.ChangeEvent<HTMLInputElement>): void {
		const { files } = event.target;

		const nextFile = files?.[0];

		if (nextFile) {
			setFile(nextFile);
		}
	}

	function onDocumentLoadSuccess({
		numPages: nextNumPages,
	}: PDFDocumentProxy): void {
		setNumPages(nextNumPages);
	}

	const handleNextPage = () => {
		if (!flipBook?.current) return;
		flipBook.current.pageFlip().flipNext();
	};

	const handlePrevPage = () => {
		if (!flipBook?.current) return;
		flipBook.current.pageFlip().flipPrev();
	};

	const handleFlip = ({ data: pageNumber }: { data: number }) => {
		setCurrentPage(pageNumber);
	};

	return (
		<div className="w-fit mx-auto pt-8" ref={setContainerRef}>
			<div
				className={twMerge(
					" p-3 bg-[color:var(--foreground)] text-[color:var(--white)] font-[700] rounded-[4px] mb-3",
				)}
				style={{
					letterSpacing: "3px",
				}}
				data-aos="fade-down"
			>
				Bronchure
			</div>
			<Document
				file={file}
				onLoadSuccess={onDocumentLoadSuccess}
				options={options}
			>
				<HTMLFlipBook
					width={400}
					height={600}
					className={""}
					style={{}}
					startPage={1}
					size={"fixed"}
					minWidth={0}
					maxWidth={0}
					minHeight={0}
					maxHeight={0}
					drawShadow
					flippingTime={1}
					usePortrait={false}
					startZIndex={1}
					autoSize
					maxShadowOpacity={0}
					showCover={false}
					mobileScrollSupport
					clickEventForward
					useMouseEvents
					swipeDistance={1}
					showPageCorners
					ref={(component) => (flipBook.current = component)}
					disableFlipByClick={false}
					onFlip={handleFlip}
				>
					{Array.from(new Array(numPages), (el, index) => (
						<div key={`page_${index + 1}`}>
							<Page
								pageNumber={index + 1}
								// width={
								// 	containerWidth ? Math.min(containerWidth, maxWidth) : maxWidth
								// }
								width={400}
								height={600}
							/>
						</div>
					))}
				</HTMLFlipBook>
			</Document>
			<div className="flex justify-center items-center pb-5">
				<Button
					onClick={handlePrevPage}
					className="mr-3 h-[40px]"
					disabled={currentPage < 2}
				>
					{/* <span>Back</span> */}
					<AiOutlineArrowLeft />
				</Button>
				<Button
					onClick={handleNextPage}
					className="h-[40px]"
					disabled={currentPage >= numPages - 2}
				>
					{/* <span>Next</span> */}
					<AiOutlineArrowRight />
				</Button>
			</div>
		</div>
	);
}

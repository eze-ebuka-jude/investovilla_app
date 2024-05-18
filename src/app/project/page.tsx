import React from "react";
import Header from "./components/Header";
import Carousel from "./components/Carousel";
import CountMetrics from "./components/CountMetrics";
import Footer from "./components/Footer";
import OurServices from "./components/OurServices";
import Values from "./components/Values";
import WhyChooseUs from "./components/WhyChooseUs";
import HowItWorks from "./components/HowItWorks";
import DocumentViewer from "../components/DocumentViewer"

export default function InvestovillaPage() {
	return (
		<main className="min-h-[100dvh] flex flex-col">
			<section className="flex-1 flex flex-col">
				<Header />
				<Carousel />
				<WhyChooseUs />
				<OurServices />
				<Values />
				<CountMetrics />
				<HowItWorks />
				<DocumentViewer />
			</section>
			<Footer />
		</main>
	);
}

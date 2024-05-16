import Header from "./components/Header";
import Footer from "./components/Footer";
import { ContactUs } from "./components/ContactForm";

export default function InvestovillaPage() {
	return (
		<main className="min-h-[100dvh] flex flex-col">
			<section className="flex-1 flex flex-col">
				<Header />
				<ContactUs />
			</section>
			<Footer />
		</main>
	);
}

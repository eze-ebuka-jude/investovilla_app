import Header from "./components/Header";
import Footer from "./components/Footer";
import ContactForm from "./components/ContactForm"

export default function InvestovillaPage() {
	return (
		<main className="min-h-[100dvh] flex flex-col">
			<section className="flex-1 flex flex-col">
				<Header />
				<ContactForm />
			</section>
			<Footer />
		</main>
	);
}

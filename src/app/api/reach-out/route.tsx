export const dynamic = "force-dynamic";
import nodemailer from "nodemailer";

const mailConfig = {
	SMTP_HOST: "smtp.gmail.com",
	SMTP_USER: "chiexclusive1151@gmail.com",
	SMTP_PASS: "ytar hgsh oqiz ujvi",
	SMTP_PORT: 465,
};
// Create a transporter using your SMTP settings
const transporter = nodemailer.createTransport({
	host: mailConfig.SMTP_HOST,
	port: mailConfig.SMTP_PORT,
	secure: true,
	auth: {
		user: mailConfig?.SMTP_USER,
		pass: mailConfig?.SMTP_PASS,
	},
});

export async function POST(request: Request) {
	const body = await request.json();

	const mailOptions = {
		from: mailConfig.SMTP_USER,
		to: body.email,
		subject: body.title,
		text: `${body.firstName} ${body.lastName}: ${body.message}`,
	};

	try {
		await transporter.sendMail(mailOptions);
	} catch {}

	return Response.json(body);
}

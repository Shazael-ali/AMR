import { translate } from "@/lib/metadata"
import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { EmailRule } from "@/modules/form/rules/email"
import { RequiredRule } from "@/modules/form/rules/required"

export class ContactForm extends Model {
	get fullName(): Field {
		return this.field("fullName", "Full Name", this.initData?.fullName ?? "")
	}

	get email(): Field {
		return this.field("email", "Email Address", this.initData?.email ?? "")
	}

	get phoneNumber(): Field {
		return this.field(
			"phoneNumber",
			"Phone Number",
			this.initData?.phoneNumber ?? "",
		)
	}

	get language(): Field {
		return this.field("language", "language", this.initData?.language ?? "")
	}

	get message(): Field {
		return this.field("message", "Your Message", this.initData?.message ?? "")
	}
	get recap(): Field {
		return this.field("recap", translate("Recap", this.initData?.recap ?? ""))
	}

	get rules(): any[] {
		return [
			[
				[
					this.fullName,
					this.email,
					this.phoneNumber,
					this.message,
					this.language,
				],
				RequiredRule,
			],
			[[this.email], EmailRule],
		]
	}
}

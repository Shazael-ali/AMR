import { translate } from "@/lib/metadata"
import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { EmailRule } from "@/modules/form/rules/email"
import { RequiredRule } from "@/modules/form/rules/required"

export class CareerForm extends Model {
	get title(): Field {
		return this.field("title", "Career", this.initData?.title ?? "")
	}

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

	get cv(): Field {
		return this.field("cv", "CV", this.initData?.cv ?? "")
	}
	get recap(): Field {
		return this.field("recap", translate("Recap"), this.initData?.recap ?? "")
	}

	get rules(): any[] {
		return [
			[
				[this.fullName, this.email, this.cv, this.phoneNumber, this.language],
				RequiredRule,
			],
			[[this.email], EmailRule],
		]
	}
}

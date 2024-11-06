import { translate } from "@/lib/metadata"
import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { EmailRule } from "@/modules/form/rules/email"
import { RequiredRule } from "@/modules/form/rules/required"

export class ListForm extends Model {
	get full_name(): Field {
		return this.field("full_name", "Full Name", this.initData?.full_name ?? "")
	}

	get email(): Field {
		return this.field("email", "Email Address", this.initData?.email ?? "")
	}

	get phone(): Field {
		return this.field("phone", "Phone Number", this.initData?.phoneNumber ?? "")
	}

	get type(): Field {
		return this.field(
			"type",
			"Listing Type",
			this.initData?.listingType ?? {
				value: "sale",
				label: "Sale",
			},
		)
	}

	get propertyType(): Field {
		return this.field(
			"propertyType",
			"Property Type",
			this.initData?.propertyType ?? {
				value: "residential",
				label: "Residential",
			},
		)
	}

	get property_address(): Field {
		return this.field(
			"property_address",
			"Property Address",
			this.initData?.propertyAddress ?? "",
		)
	}
	get recap(): Field {
		return this.field("recap", translate("Recap"), this.initData?.recap ?? "")
	}

	get rules(): any[] {
		return [
			[
				[this.full_name, this.email, this.type, this.property_address],
				RequiredRule,
			],
			[[this.email], EmailRule],
		]
	}
}

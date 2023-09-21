import { translate } from "@/lib/metadata"
import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { CompareRule } from "@/modules/form/rules/compare"
import { EmailRule } from "@/modules/form/rules/email"
import { RequiredRule } from "@/modules/form/rules/required"
import { PasswordRule } from "@/modules/form/rules/password"
import { StringRule } from "@/modules/form/rules/string"

export class Client extends Model {
	get id(): Field {
		return this.field("id", translate("ID"), this.initData?.id ?? "")
	}

    get name(): Field {
		return this.field(
			"name",
			translate("Full Name"),
			this.initData?.username ?? "",
		)
	}

	get username(): Field {
		return this.field(
			"username",
			translate("Email"),
			this.initData?.username ?? "",
		)
	}

	get password(): Field {
		return this.field("password", translate("Password"), "")
	}

    get phone(): Field {
		return this.field("phone", translate("Phone"), "")
	}

    get privacy(): Field {
		return this.field("privacy", translate("Privacy"),this.initData?.privacy ?? "")
	}

	get confirmPassword(): Field {
		return this.field("confirmPassword", translate("Confirm Password"), "")
	}

	get status(): Field {
		return this.field(
			"status",
			translate("Status"),
			this.initData?.status ?? "enabled",
		)
	}

	get rules(): any[] {
		return [
			[
				[this.username,this.name, this.password, this.confirmPassword],
				StringRule,
			],
			[[this.username,this.name,this.privacy,this.phone], RequiredRule],
			[[this.username], EmailRule],
			[[this.password], PasswordRule],
			[
				[this.password, this.confirmPassword],
				RequiredRule,
				(required: RequiredRule) => required.enabled(() => this.isNewRecord),
			],
			[
				[this.confirmPassword],
				CompareRule,
				(compare: CompareRule) => compare.compareWith(this.password),
			],
		]
	}
}

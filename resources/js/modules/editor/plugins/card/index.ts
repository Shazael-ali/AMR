
const icon = `
<svg width="512" height="512" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" clip-rule="evenodd" d="M498.179 253.098L276.483 439.125C272.387 442.538 266.243 442.026 262.83 437.93L144.217 296.618C140.803 292.522 141.315 286.378 145.411 282.965L367.108 96.9385C371.204 93.5251 377.348 94.0371 380.761 98.1331L499.374 239.445C502.788 243.541 502.275 249.685 498.179 253.098ZM129.369 296.106L243.886 432.64C241.667 432.64 239.62 431.957 237.742 430.421L96.4302 311.808C92.3342 308.394 91.8222 302.25 95.2355 298.154L281.262 76.4585C284.676 72.3625 290.82 71.8505 294.916 75.2638L335.363 109.226L130.563 281.088C126.126 284.672 125.443 291.498 129.369 296.106ZM81.5822 313.685L221.699 431.274C218.969 432.64 215.555 432.64 212.654 430.933L52.9102 338.773C48.3022 336.042 46.7662 330.24 49.3262 325.461L194.051 74.7518C196.782 70.1438 202.585 68.6078 207.363 71.1678L250.201 95.9145L80.2168 298.496C76.4622 303.104 76.9742 309.93 81.5822 313.685ZM38.7448 343.21L197.806 435.029C195.587 436.224 192.857 436.394 190.297 435.37L17.0702 372.224C12.1208 370.346 9.39016 364.885 11.2675 359.765L110.254 87.7225C112.131 82.7731 117.593 80.0425 122.713 81.9198L167.769 98.3038L34.8195 328.533C31.7475 333.653 33.4542 340.138 38.7448 343.21Z" fill="black"/>
</svg>
`

import { App, createApp, } from "vue"
import AppVue from "./app.vue"

export default class Card {
	appInstance: any
	data: any

	constructor({ api, config, data, block }) {
		console.log({ api, config, data, block })
		this.data = data
	}

	static get toolbox() {
		return {
			title: "Card",
			icon,
		}
	}

	render() {
		const container: any = document.createElement("div")
		// container.classList.add("row-block")
		const app: App<Element> = createApp(AppVue, { data: this.data })
		this.appInstance = app.mount(container)
		return container
	}

	async save(blockContent) {
		const valid = await this.appInstance?.validate()
		if (valid) {
			return {
				...this.appInstance?.form(),
			}
		} else {
			// dangerToast({ title: 'Invalid Form Data' })
		}
	}
}
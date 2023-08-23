import { nl2br } from '@/lib/helper/strings';
import { View } from "@/modules/editor/core/view"

export default class extends View {
	render(): string {
		const { title, text, image, direction } = this.block.data
		const imageHtml = image ? `	<div class="img">
		<img src="${image.url}" alt="image">
	</div>` : ``

		if (direction == 'top') {
			return `	
		<div class="col">` +
				imageHtml
				+ `
			<div class="cont">
				<h2>${title}</h2>
				<p>${nl2br(text)}</p>
			</div>
   		 </div>
		`
		} else {
			return `	
			<div class="col">
				<div class="cont">
					<h2>${title}</h2>
					<p>${nl2br(text)}</p>
				</div>` +
				imageHtml
				+ `
				</div>
			`
		}

	}
}

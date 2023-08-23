import { nl2br } from '@/lib/helper/strings';
import { View } from "@/modules/editor/core/view"

export default class extends View {
	render(): string {
		const { label, content } = this.block.data
		function generateRandomId(length: number): string {
			const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
			let result = "";
			for (let i = 0; i < length; i++) {
				const randomIndex = Math.floor(Math.random() * charset.length);
				result += charset.charAt(randomIndex);
			}
			return result;
		}

		const randomId = generateRandomId(8); // Change the length as needed
		const collapseId = `collapse_${randomId}`;

		return `	
		<div class='collapse-item'>
			<div class='collapse-head'>
				<p>${label}</p>
				<button class="btn" type ="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="false" aria-controls="${collapseId}" >
					<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M8.66406 11.0524H1.9974C1.61962 11.0524 1.30295 10.9246 1.0474 10.6691C0.79184 10.4135 0.664063 10.0969 0.664063 9.71908C0.664063 9.3413 0.79184 9.02463 1.0474 8.76907C1.30295 8.51352 1.61962 8.38574 1.9974 8.38574H8.66406V1.71908C8.66406 1.3413 8.79184 1.02463 9.04739 0.769075C9.30295 0.51352 9.61962 0.385742 9.9974 0.385742C10.3752 0.385742 10.6918 0.51352 10.9474 0.769075C11.203 1.02463 11.3307 1.3413 11.3307 1.71908V8.38574H17.9974C18.3752 8.38574 18.6918 8.51352 18.9474 8.76907C19.203 9.02463 19.3307 9.3413 19.3307 9.71908C19.3307 10.0969 19.203 10.4135 18.9474 10.6691C18.6918 10.9246 18.3752 11.0524 17.9974 11.0524L11.3307 11.0524L11.3307 17.7191C11.3307 18.0969 11.203 18.4135 10.9474 18.6691C10.6918 18.9246 10.3752 19.0524 9.9974 19.0524C9.61962 19.0524 9.30295 18.9246 9.04739 18.6691C8.79184 18.4135 8.66406 18.0969 8.66406 17.7191V11.0524Z" fill="#1B680E"/>
					</svg>
				</button>
			</div>
			<div class="collapse" id="${collapseId}">
				<p>${nl2br(content)}</p>
			</div>
		</div>
		`
	}
}

import { api } from "@/lib/api"
import { defineStore } from "pinia"
import { ref, shallowRef } from "vue"
import { rooms } from "@/lib/helper/property"
import { areas } from "@/lib/vars"

export const useOffPlaneStore = defineStore("offPlan", () => {
	const page = ref<number>(1)
	const perPage = ref<number>(4)
	const pages = ref<number>(0)
	const total = ref<number>(0)
	const contents = shallowRef<any[]>([])
	const developersContent = shallowRef<any[]>([])
	const residentialList = ref<any[]>([])
	const commertialList = ref<any[]>([])
	const filteredDevelopers = shallowRef<any[]>([])
	const filterAreas = shallowRef<string[]>(areas)
	const selectedDeveloper = ref<string>("")
	const selectedYear = ref<string>("")
	const selectedPaymentPlan = ref<string>("")
	const selectedRoom = ref<string>("")
	const selectedArea = ref<string>("")
	const selectedPropertyType = ref<string>("")
	const selectedPrice = ref<string>("")
	const roomList = ref<any[]>(rooms)
	const areaList = ref<string[]>(areas)

	const filterDeveloper = (event: Event) => {
		const searchKeyword = (event.target as HTMLInputElement).value.toLowerCase()
		filteredDevelopers.value = developersContent.value.filter((developer) =>
			developer.name.toLowerCase().includes(searchKeyword),
		)
	}
	const filterByArea = (event: Event) => {
		const searchKeyword = (event.target as HTMLInputElement).value.toLowerCase()
		filterAreas.value = areaList.value.filter((area) =>
			area.toLowerCase().includes(searchKeyword),
		)
	}

	const setFieldValue = (type: string, data: any | null) => {
		if (type === "developer") {
			selectedDeveloper.value = data?.name || "" // Reset to empty string if data is null
		}
		if (type === "handHover") {
			selectedYear.value = data || ""
		}
		if (type === "PosthandHover") {
			selectedPaymentPlan.value = data || ""
		}
		if (type === "room") {
			selectedRoom.value = data || ""
		}
		if (type === "area") {
			selectedArea.value = data || ""
		}
		if (type === "property") {
			selectedPropertyType.value = data || ""
		}
		if (type === "price") {
			selectedPrice.value = data || ""
		}

		// Call filter with all selected values
		filter(
			selectedDeveloper.value,
			selectedYear.value,
			selectedPaymentPlan.value,
			selectedRoom.value,
			selectedArea.value,
			selectedPropertyType.value,
			selectedPrice.value,
		)
		reset()
	}

	const reset = () => {
		contents.value = []
		page.value = 1
	}

	const loadMore = () => {
		if (page.value < pages.value) {
			page.value++ // Increment the page number
			filter(
				selectedDeveloper.value,
				selectedYear.value,
				selectedPaymentPlan.value,
				selectedRoom.value,
				selectedArea.value,
				selectedPropertyType.value,
				selectedPrice.value,
			)
		}
	}

	const getYearRange = () => {
		const currentYear = new Date().getFullYear()
		const endYear = currentYear + 6
		const yearRange: number[] = []
		for (let year: number = currentYear; year <= endYear; year++) {
			yearRange.push(year)
		}
		return yearRange
	}

	let xhr: any = null
	const filter = (
		developerKeyword: string | null,
		year: string | null,
		paymentPlan: string | null,
		room: string | null,
		area: string | null,
		propertyType: string | null,
		price: string | null,
	) => {
		if (xhr) {
			xhr.abort()
		}

		const params: string[] = [
			"expand=local",
			`page=${page.value}`,
			`per-page=${perPage.value}`,
		]

		if (developerKeyword) {
			params.push(`keyword=${developerKeyword.trim()}`)
		}
		if (year) {
			params.push(`handover=${year}`)
		}
		if (paymentPlan) {
			params.push(`posthandover=${paymentPlan.trim()}`)
		}
		if (room) {
			params.push(`room=${room}`)
		}
		if (area) {
			params.push(`area=${area}`)
		}
		if (propertyType) {
			params.push(`propertyType=${propertyType}`)
		}
		if (price) {
			params.push(`price=${price}`)
		}

		// Construct the URL with all the parameters
		const url = `/off-plan/filter?${params.join("&")}`

		// Update the browser URL using Vue Router
		// router.push({
		// 	path: "/off-plan",
		// 	query: Object.fromEntries(params.map((param) => param.split("="))),
		// })

		api()
			.get(url, {})
			.then(({ data, header }: any) => {
				total.value = parseInt(header("x-pagination-total-count")) ?? 0
				page.value = parseInt(header("x-pagination-current-page")) ?? 1
				perPage.value = parseInt(header("x-pagination-per-page")) ?? 1
				pages.value = parseInt(header("x-pagination-page-count")) ?? 0
				contents.value = [...contents.value, ...data]
				//btnElt.value.stop()
			})
			.catch((error) => {
				console.error("API request error:", error)
			})
			.finally(() => {
				xhr = null
			})
	}
	const getResidentials = () => {
		api()
			.get("off-plan/get-residentials")
			.then((res: any) => {
				residentialList.value = res.data
			})
			.catch((error) => {
				console.log("API ERROR", error)
			})
	}

	const getCommercials = () => {
		api()
			.get("off-plan/get-commertials")
			.then((res: any) => {
				console.log(res)
				commertialList.value = res.data
			})
			.catch((error) => {
				console.log("API ERROR", error)
			})
	}

	const getDevelopers = () => {
		api()
			.get("off-plan/get-developer")
			.then((developers: any) => {
				developersContent.value = developers.data
				filteredDevelopers.value = developers.data
			})
			.catch((error) => {
				console.log("API ERROR", error)
			})
	}

	return {
		getDevelopers,
		filter,
		contents,
		developersContent,
		filterDeveloper,
		filteredDevelopers,
		setFieldValue,
		selectedDeveloper,
		getYearRange,
		roomList,
		areaList,
		filterAreas,
		filterByArea,
		getResidentials,
		getCommercials,
		commertialList,
		residentialList,
		loadMore,
		page,
		pages,
	}
})

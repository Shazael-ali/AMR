import { api } from "@/lib/api"
import { defineStore } from "pinia"
import { onMounted, ref, shallowRef } from "vue"
import { price, rooms } from "@/lib/helper/property"
import { areas } from "@/lib/vars"

export const useOffPlaneStore = defineStore("offPlan", () => {
	const page = ref<number>(1)
	const perPage = ref<number>(8)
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
	const selectedMinPrice = ref<string>("")
	const selectedMaxPrice = ref<string>("")

	const roomList = ref<any[]>(rooms)
	const areaList = ref<string[]>(areas)
	const priceList = ref<any[]>(price)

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
		switch (type) {
			case "developer":
				selectedDeveloper.value = data?.name || ""
				break
			case "handHover":
				selectedYear.value = data || ""
				break
			case "PosthandHover":
				selectedPaymentPlan.value = data || ""
				break
			case "room":
				selectedRoom.value = data || ""
				break
			case "area":
				selectedArea.value = data || ""
				break
			case "propertyType":
				selectedPropertyType.value = data || ""
				break
			case "minPrice":
				selectedMinPrice.value = data || ""
				break
			case "maxPrice":
				selectedMaxPrice.value = data || ""
				break
		}

		applyFilters()
		reset()
	}

	const reset = () => {
		contents.value = []
		page.value = 1
	}

	const loadMore = () => {
		if (page.value < pages.value) {
			page.value++
			applyFilters()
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

	onMounted(() => {
		applyFilters()
	})
	let xhr: any = null
	const applyFilters = () => {
		if (xhr) {
			console.log(xhr.statusText)
			xhr.abort()
		}
		console.log("page", page)
		console.log("pages", pages)
		const params: string[] = [
			"expand=local",
			`page=${page.value}`,
			`per-page=${perPage.value}`,
		]

		if (selectedDeveloper.value) {
			params.push(`developer=${selectedDeveloper.value}`)
		}
		if (selectedYear.value) {
			params.push(`handover=${selectedYear.value}`)
		}
		if (selectedPaymentPlan.value) {
			params.push(`posthandover=${selectedPaymentPlan.value.trim()}`)
		}
		if (selectedRoom.value) {
			params.push(`room=${selectedRoom.value}`)
		}
		if (selectedArea.value) {
			params.push(`area=${selectedArea.value}`)
		}
		if (selectedPropertyType.value) {
			params.push(`propertyType=${selectedPropertyType.value}`)
		}
		if (selectedMinPrice.value) {
			params.push(`minPrice=${selectedMinPrice.value}`)
		}
		if (selectedMaxPrice.value) {
			params.push(`maxPrice=${selectedMaxPrice.value}`)
		}

		const url = `/off-plan/filter?${params.join("&")}`

		api()
			.get(url, {})
			.then(({ data, header }: any) => {
				console.log(data)
				console.log("per page", perPage.value)
				console.log("pages", pages)
				total.value = parseInt(header("x-pagination-total-count")) ?? 0
				page.value = parseInt(header("x-pagination-current-page")) ?? 1
				perPage.value = parseInt(header("x-pagination-per-page")) ?? 1
				pages.value = parseInt(header("x-pagination-page-count")) ?? 0
				console.log("per page", perPage.value)
				console.log("pages", pages.value)
				contents.value = [...contents.value, ...data]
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
		applyFilters,
		contents,
		developersContent,
		filterDeveloper,
		filteredDevelopers,
		setFieldValue,
		selectedDeveloper,
		getYearRange,
		roomList,
		areaList,
		priceList,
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

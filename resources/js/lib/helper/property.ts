import { successToast, warningToast } from "@/modules/bootstrap/lib/toast"
import { confirm } from "@/modules/bootstrap/lib/confirm"
import { api } from "@/lib/api"
import { metadata } from "@/lib/metadata"
const baseUrl = metadata()?.url?.base.absolute

interface Item {
	value: any
	label: string
}
export const baths: Item[] = [
	// { label: '0', value: '0' },
	{ label: "1", value: "1" },
	{ label: "2", value: "2" },
	{ label: "3", value: "3" },
	{ label: "4", value: "4" },
	{ label: "5", value: "5" },
	{ label: "6+", value: "6+" },
	// { label: '7', value: '7' },
	// { label: '8', value: '8' },
	// { label: '9', value: '9' },
	// { label: '10', value: '10' },
	// { label: '11', value: '11' },
	// { label: '12', value: '12' },
	// { label: '13', value: '13' },
	// { label: '14', value: '14' },
	// { label: '15', value: '15' },
	// { label: '16', value: '16' },
	// { label: '17', value: '17' },
	// { label: '18', value: '18' },
	// { label: '19', value: '19' },
	// { label: '20', value: '20' },
	// { label: '20+', value: '20+' },
]

export const beds: Item[] = [
	{ label: "Studio", value: "studio" },
	{ label: "1", value: "1" },
	{ label: "2", value: "2" },
	{ label: "3", value: "3" },
	{ label: "4", value: "4" },
	{ label: "5", value: "5" },
	{ label: "6", value: "6" },
	{ label: "7", value: "7" },
	{ label: "8+", value: "8+" },
	// { label: '9', value: '9' },
	// { label: '10', value: '10' },
	// { label: '11', value: '11' },
	// { label: '12', value: '12' },
	// { label: '13', value: '13' },
	// { label: '14', value: '14' },
	// { label: '15', value: '15' },
	// { label: '16', value: '16' },
	// { label: '17', value: '17' },
	// { label: '18', value: '18' },
	// { label: '19', value: '19' },
	// { label: '20', value: '20' },
	// { label: '20+', value: '20+' },
]

export const prices: Item[] = [
	{ label: "AED 100,000", value: "100000" },
	{ label: "AED 150,000", value: "150000" },
	{ label: "AED 200,000", value: "200000" },
	{ label: "AED 250,000", value: "250000" },
	{ label: "AED 300,000", value: "300000" },
	{ label: "AED 350,000", value: "350000" },
	{ label: "AED 400,000", value: "400000" },
	{ label: "AED 450,000", value: "450000" },
	{ label: "AED 500,000", value: "500000" },
	{ label: "AED 550,000", value: "550000" },
	{ label: "AED 600,000", value: "600000" },
	{ label: "AED 650,000", value: "650000" },
	{ label: "AED 700,000", value: "700000" },
	{ label: "AED 750,000", value: "750000" },
	{ label: "AED 800,000", value: "800000" },
	{ label: "AED 850,000", value: "850000" },
	{ label: "AED 900,000", value: "900000" },
	{ label: "AED 950,000", value: "950000" },
	{ label: "AED 1,000,000", value: "1000000" },
	{ label: "AED 1,050,000", value: "1050000" },
	{ label: "AED 1,100,000", value: "1100000" },
	{ label: "AED 1,150,000", value: "1150000" },
	{ label: "AED 1,200,000", value: "1200000" },
	{ label: "AED 1,250,000", value: "1250000" },
	{ label: "AED 1,300,000", value: "1300000" },
	{ label: "AED 1,350,000", value: "1350000" },
	{ label: "AED 1,400,000", value: "1400000" },
	{ label: "AED 1,450,000", value: "1450000" },
	{ label: "AED 1,500,000", value: "1500000" },
	{ label: "AED 1,550,000", value: "1550000" },
	{ label: "AED 1,600,000", value: "1600000" },
	{ label: "AED 1,650,000", value: "1650000" },
	{ label: "AED 1,700,000", value: "1700000" },
	{ label: "AED 1,750,000", value: "1750000" },
	{ label: "AED 1,800,000", value: "1800000" },
	{ label: "AED 1,850,000", value: "1850000" },
	{ label: "AED 1,900,000", value: "1900000" },
	{ label: "AED 1,950,000", value: "1950000" },
	{ label: "AED 2,000,000", value: "2000000" },
]

export const rooms: Item[] = [
	{ label: "Studio", value: "studio" },
	{ label: "1", value: "1" },
	{ label: "2", value: "2" },
	{ label: "3", value: "3" },
	{ label: "4", value: "4" },
	{ label: "5", value: "5" },
	{ label: "6", value: "6" },
	{ label: "7", value: "7" },
	{ label: "8", value: "8" },
	{ label: "9", value: "9" },
	{ label: "10", value: "10" },
	{ label: "11", value: "11" },
	{ label: "12", value: "12" },
	{ label: "13", value: "13" },
	{ label: "14", value: "14" },
	{ label: "15", value: "15" },
	{ label: "16", value: "16" },
	{ label: "17", value: "17" },
	{ label: "18", value: "18" },
	{ label: "19", value: "19" },
	{ label: "20", value: "20" },
	{ label: "20+", value: "20+" },
]
export const price: Item[] = [
	{ label: "300000", value: "300,000" },
	{ label: "500000", value: "500,000" },
	{ label: "1000000", value: "1,000,000" },
	{ label: "2000000", value: "2,000,000" },
	{ label: "3000000", value: "3,000,000" },
	{ label: "4000000", value: "4,000,000" },
	{ label: "5000000", value: "5,000,000" },
	{ label: "6000000", value: "6,000,000" },
	{ label: "7000000", value: "7,000,000" },
	{ label: "8000000", value: "8,000,000" },
	{ label: "9000000", value: "9,000,000" },
	{ label: "10000000", value: "10,000,000" },
	{ label: "20000000", value: "20,000,000" },
	{ label: "25000000", value: "25,000,000" },
	{ label: "30000000", value: "30,000,000" },
	{ label: "40000000", value: "40,000,000" },
	{ label: "50000000", value: "50,000,000" },
	{ label: "15000000", value: "15,000,000" },
]
export const addToWishlist = (id: number, event) => {
	api()
		.post("/add-to-wishlist", { id: id })
		.then((response: any) => {
			switch (response.data) {
				case 1:
					successToast(`Item added to Your Wishlist`)
					var childElement = event.target.querySelector("svg")
					childElement.classList.add("active")
					break
				case 0:
					warningToast(`Item has been removed to Your Wishlist`)
					var childElement = event.target.querySelector("svg")
					childElement.classList.remove("active")
					break
				case -1:
					confirm(
						`You Must be logged in`,
						"Click Yes Button to redirect into The Login's Page",
					).then((confirmed: boolean) => {
						if (confirmed) {
							window.location.href = baseUrl + "/Login"
						}
					})
					break
				default:
					console.log("default")
			}
		})
}

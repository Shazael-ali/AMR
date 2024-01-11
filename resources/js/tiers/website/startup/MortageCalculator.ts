/**
 * MortageCalculator.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, September 11, 2023 at 11:24 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/MortageCalculator.vue"
import bootstrap from "../bootstrap/MortageCalculator"

const app = createApp("mortagecalculator", AppComponent)
bootstrap(app)
app.mount()

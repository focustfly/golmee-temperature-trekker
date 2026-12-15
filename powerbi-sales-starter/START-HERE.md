# Navy Sales Starter: build your first custom Power BI template

You'll build a polished 2-page sales report in the style from the reel: a dark side menu, a KPI row with one blue "hero" card, and white rounded cards. Then you'll save it as a reusable **template (.pbit)**.

It takes about 45–60 minutes the first time. Follow the steps in order.

## What's in this kit

| File | What it is |
|---|---|
| `data/SalesSample.xlsx` | Practice data: about 6,500 orders from Jan 2025 to Nov 2026, with customers, products and monthly targets |
| `theme/NavySalesStarter.json` | The **theme**: colours, fonts and the look of every chart, in one file |
| `backgrounds/01_Overview.png` | Page 1 background: side menu, title, KPI row and card shapes |
| `backgrounds/02_Customers.png` | Page 2 background |
| `dax/1_DateTable.dax` | A formula that builds a calendar table |
| `dax/2_Measures.dax` | The formulas for every KPI (revenue, margin, year-over-year, Pareto…) |

> **The trick behind the "beautiful" look:** the cards, shadows and side menu are a **background image**. The charts sit on top with a transparent background, so they look like they live inside the cards. The theme makes every chart transparent for you.

---

## Step 1: Load the data (5 min)

1. Open **Power BI Desktop** and choose **Blank report**.
2. **Home → Get data → Excel workbook**, then pick `data/SalesSample.xlsx`.
3. In the Navigator, tick **Customers, Orders, Products, Targets**, then click **Load**.

## Step 2: Apply the theme (1 min)

**View → Themes** (click the little dropdown arrow) **→ Browse for themes**, then pick `theme/NavySalesStarter.json`.

## Step 3: Build the calendar (Date) table (5 min)

1. **Modeling → New table**.
2. Open `dax/1_DateTable.dax` in Notepad. Copy everything from `Date =` to the end, paste it into the formula bar and press **Enter**.
3. With the new **Date** table selected: **Table tools → Mark as date table**, then choose the `Date` column.
4. Fix the month order so charts don't sort months alphabetically:
   - Click the **Month** column, then **Column tools → Sort by column → Month Number**.
   - Click the **Year Month** column, then **Sort by column → Year Month Sort**.

## Step 4: Connect the tables (5 min)

Click the **Model view** icon on the far left (the 3 linked boxes). Power BI may have drawn some lines already. You need these 4 lines. To add one, drag a column onto the matching column in the other table:

| Drag from | Onto |
|---|---|
| `Orders[CustomerID]` | `Customers[CustomerID]` |
| `Orders[ProductID]` | `Products[ProductID]` |
| `Orders[OrderDate]` | `Date[Date]` |
| `Targets[MonthStart]` | `Date[Date]` |

Delete any other line Power BI drew: right-click it, then **Delete**.

> If `OrderDate` or `MonthStart` shows a clock icon, open **Table view**, click the column and set **Column tools → Data type → Date**.

## Step 5: Add the measures (10 min)

1. **Home → Enter data**. Name the table `_Measures` and click **Load**. This is just a tidy folder for your formulas.
2. Click `_Measures` in the Data pane. Then, for **each** block in `dax/2_Measures.dax`: **Home → New measure**, paste the block, press **Enter**.
   Go in order from top to bottom, because later formulas use earlier ones.
3. Format them: click a measure, then use the **Measure tools** ribbon.
   - **Currency, 0 decimals:** Revenue, Cost, Gross Margin, Revenue LY, Revenue YTD, Revenue Target, Avg Order Value
   - **Percentage, 1 decimal:** Gross Margin %, Revenue YoY %, Target Attainment %, Cumulative Revenue %, Top 10 Customer Share
   - **Whole number:** Orders Count, Active Customers, Customer Rank, Customers for 80% Revenue
4. Delete the empty `Column1` that **Enter data** created in `_Measures`.

---

## Step 6: Page 1, "Overview" (15 min)

### 6a. Put the background on the page

1. Click an empty spot on the page, then open the **Format** pane (paint-brush icon).
2. **Canvas settings → Type: 16:9**. This gives a 1280 × 720 page.
3. **Canvas background → Image → Browse**, then pick `backgrounds/01_Overview.png`. Set **Image fit: Fit** and **Transparency: 0%**.
4. Double-click the page tab at the bottom and rename it **Overview**.

### 6b. Add the visuals

For each row in the table: click the visual type in the **Visualizations** pane, drag the fields into its wells, then set its exact place under **Format → General → Properties → Size / Position**. Type the numbers from the table.

| # | Visual type | Fields | Title | X | Y | Width | Height |
|---|---|---|---|---|---|---|---|
| 1 | Slicer (style: Dropdown) | `Date[Year]` | (none) | 956 | 20 | 140 | 44 |
| 2 | Slicer (style: Dropdown) | `Orders[Region]` | (none) | 1116 | 20 | 140 | 44 |
| 3 | Card | `Revenue` | (none) | 224 | 84 | 246 | 104 |
| 4 | Card | `Gross Margin %` | (none) | 486 | 84 | 246 | 104 |
| 5 | Card | `Target Attainment %` | (none) | 748 | 84 | 246 | 104 |
| 6 | Card | `Active Customers` | (none) | 1010 | 84 | 246 | 104 |
| 7 | Line chart | X-axis `Date[Month]`; Y-axis `Revenue` and `Revenue LY` | Monthly revenue vs last year | 224 | 204 | 664 | 250 |
| 8 | Donut chart | Legend `Orders[Channel]`; Values `Revenue` | Revenue by channel | 904 | 204 | 352 | 250 |
| 9 | Clustered bar chart | Y-axis `Products[Category]`; X-axis `Revenue` | Revenue by product category | 224 | 470 | 508 | 230 |
| 10 | Table | `Orders[Region]`, `Revenue`, `Revenue YoY %`, `Gross Margin %` | Regional scorecard | 748 | 470 | 508 | 230 |

**Make the blue hero card readable (visual #3):**
Format → Visual → **Callout value → Color: white**, then **Category label → Color: white**.

> Use the classic **Card** visual. If your version of Power BI only shows "Card (new)", that works too. Turn off its own background and border so the blue shape shows through.

**Optional polish:** on the Regional scorecard, colour the YoY numbers.
Click the `Revenue YoY %` dropdown in the Columns well, then **Conditional formatting → Font color → Rules**: green if ≥ 0, red if < 0.

---

## Step 7: Page 2, "Customers" (the Pareto page) (10 min)

1. Right-click the **Overview** tab and choose **Duplicate page**. Rename the copy **Customers**.
2. Delete visuals 7–10, keeping the slicers and the 4 cards. Change the page background to `backgrounds/02_Customers.png`.
3. Change the cards' fields to: `Revenue` (keep blue) · `Top 10 Customer Share` · `Customers for 80% Revenue` · `Avg Order Value`.
4. Add these visuals:

| Visual type | Fields | Title | X | Y | Width | Height |
|---|---|---|---|---|---|---|
| Line and clustered column chart | X-axis `Customers[CustomerName]`; Column y-axis `Revenue`; Line y-axis `Cumulative Revenue %` | How concentrated is revenue? | 224 | 204 | 1032 | 280 |
| Table | `Customers[CustomerName]`, `Customer Rank`, `Revenue`, `Cumulative Revenue %` | Customer ranking | 224 | 500 | 508 | 200 |
| Clustered bar chart | Y-axis `Customers[Segment]`; X-axis `Revenue` | Revenue by segment | 748 | 500 | 508 | 200 |

**Make the Pareto chart work:**
- Click **⋯** (top-right of the chart) **→ Sort axis → Revenue**, then **⋯ → Sort axis → Sort descending**.
- Click the Customer ranking table's **Customer Rank** header to sort smallest-first.

**Optional "insight subtitle" (like the reel):**
Select the Pareto chart, then **Format → General → Title → Subtitle: On**. Next to the subtitle text, click **fx → Field value**, then pick the `Pareto Insight` measure. The subtitle now reads "Top 10 customers bring in 4x.x% of revenue" and updates with the slicers.

---

## Step 8: Side-menu navigation (5 min)

1. Go to **Overview**, then **Insert → Buttons → Navigator → Page navigator**.
2. In Format:
   - **Grid layout → Orientation: Vertical**
   - **Size / Position:** X 16, Y 116, Width 168, Height 96
   - **Style → State: Default:** Fill transparency 100%, Text color `#94A3B8`
   - **Style → State: Selected:** Fill `#2563EB`, Text color white
   - **Style → State: On hover:** Fill `#1E3557`, Text color white
3. Copy it (Ctrl+C), go to **Customers**, and paste (Ctrl+V). It lands in the same spot.

> In Power BI Desktop, **Ctrl + click** a button to use it. In the online Power BI service, a normal click works.

---

## Step 9: Save it as a template

1. **File → Save as**, then `Sales Starter.pbix`. This is your working report, with data.
2. **File → Export → Power BI template**. Write a short description, then **OK**, then `Sales Starter.pbit`.

A **.pbit** stores the layout, theme, formulas and relationships, but **no data**. When someone opens it, Power BI asks for the data file. That makes it a template you can reuse and share.

## Step 10: Use it with your own data later

**Home → Transform data → Data source settings → Change source**, then point it at your own file.
Your columns must have the **same names** as the sample's (`OrderDate`, `Revenue`, `CustomerID` …). Otherwise, rename them in Power Query.

---

## If something goes wrong

| Problem | Fix |
|---|---|
| A measure shows a red error | Check that you pasted the measures it relies on first (go top to bottom), and that table names match exactly. |
| "Revenue LY" is blank | Mark the Date table as a date table (Step 3) and connect `Orders[OrderDate]` to `Date[Date]` (Step 4). |
| Months show as Apr, Aug, Dec… | Sort `Month` by `Month Number` (Step 3). |
| Visuals don't line up with the cards | Check that the page is 16:9 and the image fit is **Fit**. Then retype the X/Y/W/H numbers. |
| A chart has a white or grey box behind it | Format → General → Effects → **Background: Off**. |
| Pareto line looks wrong | The columns must be sorted by Revenue, descending. |

## Colour palette (for your own additions)

| Role | Hex |
|---|---|
| Navy (menu) | `#0B1F3A` |
| Primary blue | `#2563EB` |
| Teal | `#14B8A6` |
| Lavender | `#8B5CF6` |
| Amber | `#F59E0B` |
| Rose (bad) | `#F43F5E` |
| Text | `#0F172A` |
| Muted text | `#64748B` |
| Page | `#F3F6FA` |

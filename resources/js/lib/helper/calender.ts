import dayjs, { Dayjs } from 'dayjs';

export type Day = {
  dayNumber: number;
  dayName: string;
  month: string;
  fullDate: string;
};

export function getNextNDays(offset: number = 0, n: number = 30): Day[] {
  const today = dayjs();
  const nextNDays: Day[] = [];

  for (let i = 0; i < n; i++) {
    const currentDate = today.add(i + offset * 30, 'day');

    const dayObject: Day = {
      dayNumber: currentDate.date(),
      dayName: currentDate.format('ddd'),
      month: currentDate.format('MMM'),
      fullDate: currentDate.format('YYYY-MM-DD'),
    };

    nextNDays.push(dayObject);
  }

  return nextNDays;
}


export function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    let formattedHours = parseInt(hours, 10);
    let amOrPm = 'AM';
  
    if (formattedHours >= 12) {
      amOrPm = 'PM';
      if (formattedHours > 12) {
        formattedHours -= 12;
      }
    }
  
    formattedHours = formattedHours.toString().padStart(2, '0');
    const formattedTime = `${formattedHours}:${minutes} ${amOrPm}`;
  
    return formattedTime;
  }
// const next30DaysList = getNextNDays(0, 30); // Retrieve the next 30 days.
// const next30DaysInNextMonth = getNextNDays(1, 30); // Retrieve the next 30 days in the following month.


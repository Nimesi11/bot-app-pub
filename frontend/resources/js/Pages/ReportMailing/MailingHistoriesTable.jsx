
export function MailingHistoriesTable({ mailingHistories }) {

    const convertDate = (dateString) => {
        if (dateString === '-') return dateString;

        const dateObject = new Date(dateString);

        // Получить компонент форматирования даты
        const dateFormatter = new Intl.DateTimeFormat('en-GB', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });

        // Форматировать дату с помощью объекта форматирования
        return dateFormatter.format(dateObject);
    };

    return <>
        <table className="table">
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Чаты</th>
                <th scope="col">Успешно</th>
                <th scope="col">Заблокировано</th>
                <th scope="col">Ошибка чата</th>
                <th scope="col">Ошибка доставки</th>
                <th scope="col">Начало</th>
                <th scope="col">Старт обработки</th>
                <th scope="col">Конец обработки</th>
                <th scope="col">Дата окончания рассылки</th>
            </tr>
            </thead>
            <tbody>
            {
                mailingHistories.map((history, index) => {
                    return <tr key={index}>
                        <th scope="row">{index}</th>
                        <td>{history.foundChats}</td>
                        <td>{history.successDelivered}</td>
                        <td>{history.chatBlocked}</td>
                        <td>{history.chatException}</td>
                        <td>{history.failure}</td>
                        <td>{ convertDate(history.dateStartMailing) }</td>
                        <td>{ convertDate(history.dateTakeToWork) }</td>
                        <td>{ convertDate(history.dateCompleteBuild) }</td>
                        <td>{ convertDate(history.dateFinished) }</td>
                    </tr>;
                })
            }
            </tbody>
        </table>
    </>;
}